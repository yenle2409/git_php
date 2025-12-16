<?php

use App\Repositories\UploadImageS3Repository;
use App\Libraries\Uploader;
use Illuminate\Http\UploadedFile;
use Weidner\Goutte\GoutteFacade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use App\Repositories\CrawalPostRepository;
use App\Models\Symbol;

if (!function_exists('public_url')) {
    /**
     * Get public url of the file that is stored on S3
     *
     * @param string $filePath
     * @param int $minutes
     * @return string
     */
    function public_url($image, int $minutes = 5): ?string
    {
        if (env('MODE_UPLOAD') == 'host') {
            $img = $image->path . $image->image_name;
        } else {
            $img = app()->make(UploadImageS3Repository::class)->getPublicUrl($image->image_name, $minutes);
        }
        return $img;
    }
}

function orderStatusText($s){
    return [0=>'Pending', 1=>'Đặt hàng',2=>'Đang giao',3=>'Hoàn thành',4=>'Huỷ'][$s];
}


if (!function_exists('public_thumb_url')) {
    /**
     * Get public url of the thumbnail file that is stored on S3
     *
     * @param string $filePath
     * @param int $minutes
     * @return string
     */
    function public_thumb_url(string $filePath, int $minutes = 5): ?string
    {
        return app()->make(UploadImageS3Repository::class)->getThumbPublicUrl($filePath, $minutes);
    }
}


if (!function_exists('handleSaveFile')) {
    function handleSaveFile(UploadedFile $file, $fileName, $directory, $oldPath = null)
    {
        $uploader = new Uploader();
        if ($oldPath) {
            $uploader->delete($oldPath);
        }
        return $uploader->store($file, $fileName, $directory);
    }
}

if (!function_exists('handleSaveFileBase64')) {
    function handleSaveFileBase64(UploadedFile $file, $fileName, $directory, $oldPath = null)
    {
        $uploader = new Uploader();
        if ($oldPath) {
            $uploader->delete($oldPath);
        }
        return $uploader->storeBase64($file, $fileName, $directory);
    }
}

if (!function_exists('serviceStorage')) {
    /**
     * @param string $path
     * @return string
     */
    function serviceStorage($path)
    {
        $domain = '';
        $checkServiceStorage = config('filesystems.default');

        $path = trim($path, '/');

        switch ($checkServiceStorage) {
            case 'public':
                $domain = asset("storage/$path");
                break;
            case 's3':
                $domain = config("filesystems.cdn_storage_url") . "/$path";
                break;
        }

        return $domain;
    }
}

if (!function_exists('handleSaveFileDocument')) {
    function handleSaveFileDocument(UploadedFile $file, $fileName, $directory, $oldPath = null)
    {
        $uploader = new Uploader();
        if ($oldPath) {
            $uploader->delete($oldPath);
        }
        return $uploader->storeDocument($file, $fileName, $directory);
    }
}

if (!function_exists('crawalData')) {
    function crawalData($crawalPostRepo, $pages, $crawalPostSymbolRepo, $crawalPostDeleteRepo)
    {
        try {
            $count = 0;

            foreach ($pages as $page) {
                try{
                    $categorySymbols = [];
                    foreach($page->categorySymbols as $value){
                        $categorySymbols[$value->category_symbol_id] = $value->category_symbol_id;
                    }
                    $symbols = Symbol::whereHas('categorySymbolSymbols', function ($query) use ($page, $categorySymbols) {
                        $query->whereIn('category_symbol_symbols.category_symbol_id', $categorySymbols);
                    })->where('status', STATUS_ACTIVE)->get();
                    $crawler = GoutteFacade::request('GET', $page->link);
                    $class_list_link = explode(';', $page->class_list_link);
                    $links = [];
                    if ($class_list_link) {
                        foreach ($class_list_link as $class_link) {
                            $class_link = ltrim($class_link);
                            $class_link = rtrim($class_link);
                            $list_link = $crawler->filter($class_link)->each(function ($node) {
                                return $node->attr('href');
                            });
                            $links = array_merge($links, $list_link);
                        }
                    }

                    $parse_url = parse_url($page->link);
                    if (!isset($parse_url['scheme']) || !isset($parse_url['host'])) {
                        continue;
                    }
                    $base_url = $parse_url['scheme'] . '://' . $parse_url['host'] . '/';
                    $base_url1 = $parse_url['scheme'] . '://' . $parse_url['host'];
                    $count_post = 0;
                    // dd($links);
                    foreach ($links as $link) {
                        $count_post++;
                        if ($count_post == 35) break;
                        $title = null;
                        $content = null;
                        $sort_description = null;
                        $image = null;
                        if (strpos($link, "http") !== false) {
                            $link = $link;
                        } else {
                            $link = $base_url . $link;
                        }
                        // dd($link);
                        $crawler_link = GoutteFacade::request('GET', $link);
                        $title_return = $crawler_link->filter($page->class_title)->each(function ($node) {

                            return $node->text();
                        });
                        if ($title_return) {
                            if (is_array($title_return)) {
                                $title = $title_return[0];
                            } else {
                                $title = $title_return;
                            }
                        }

                        //sort_description
                        $sort_description_return = $crawler_link->filter($page->class_sort_description)->each(function ($node) {
                            return $node->text();
                        });
                        if ($sort_description_return) {
                            if (is_array($sort_description_return)) {
                                $sort_description = $sort_description_return[0];
                            } else {
                                $sort_description = $sort_description_return;
                            }
                        }

                        //image
                        try {
                            $image_return = $crawler_link->filter($page->class_image)->each(function ($node) {
                                return ($node->attr('src')) ? ($node->attr('src')) : ($node->attr('data-src'));
                            });

                            if ($image_return) {
                                if (is_array($image_return)) {
                                    $image = $image_return[0];
                                } else {
                                    $image = $image_return;
                                }
                                $parse_image = parse_url($image);
                                if (!isset($parse_image['scheme']) || !isset($parse_image['host'])) {
                                    $image = $base_url . ltrim($image,'/');
                                }
                            }else{
                                $image =null;
                            }
                        } catch (\Throwable $th) {
                            $image = null;
                        }
                        //content
                        $content_return = $crawler_link->filter($page->class_description)->each(function ($node) {
                            return $node->html();
                        });
                        if ($content_return) {
                            if (is_array($content_return)) {
                                $content = $content_return[0];
                            } else {
                                $content = $content_return;
                            }
                        }

                        $content_text_return = $crawler_link->filter($page->class_description)->each(function ($node) {
                            return $node->text();
                        });
                        if ($content_text_return) {
                            if (is_array($content_text_return)) {
                                $content_text = $content_text_return[0];
                            } else {
                                $content_text = $content_text_return;
                            }
                        }

                        //content
                        $author_return = $crawler_link->filter($page->class_author)->each(function ($node) {
                            return $node->html();
                        });
                        if ($author_return) {
                            if (is_array($author_return)) {
                                $author = $author_return[0];
                            } else {
                                $author = $author_return;
                            }
                        }
                        if (strpos($link, "http") !== false) {
                            $parse = parse_url($link);
                            $slug = $parse['path'];
                        } else {
                            $slug = $link;
                        }
                        $data = [
                            'image' => $image,
                            'image_crawal' => $image,
                            'sort_description' => $sort_description,
                            'description' => $content,
                            'title' => $title,
                            'slug' => $slug,
                            'author' => $author ?? 'onadafx',
                            'title_link' => $base_url1 . $slug,
                            'page_crawal_id' => $page->id,
                            'status' => STATUS_ACTIVE,
                        ];
                        // dd($data);
                        if (!$title || !$content) {
                            continue;
                        }

                        $list_symbol_ids = [];
                        foreach ($symbols as $symbol) {
                            if ((strpos(strtolower($content_text), strtolower($symbol->slug)) !== false) || (strpos(strtolower($title), strtolower($symbol->slug)) !== false)) {
                                $list_symbol_ids[] = $symbol->id;
                            }
                        }
                        if ($list_symbol_ids) {   
                            $check_delete = $crawalPostDeleteRepo->where('page_crawal_id', $page->id)->where('title', $title)->first();
                            $check_crewal_post = $crawalPostRepo->where('page_crawal_id', $page->id)->where('title', $title)->first();
                            if (!$check_crewal_post && !$check_delete) {
                                $data_create = $crawalPostRepo->create($data);

                                if ($data_create) {
                                    $count++;
                                    if ($list_symbol_ids) {
                                        foreach ($list_symbol_ids as $symbol_id) {
                                            $data_crawal_symbol = [
                                                'crawal_post_id' => $data_create->id,
                                                'symbol_id' => $symbol_id,
                                                'status' => STATUS_ACTIVE
                                            ];
                                            if (!$crawalPostSymbolRepo->create($data_crawal_symbol)) {
                                                Log::error('Crate Crawal Symbol Fail');
                                                continue;
                                            }
                                        }
                                    }
                                    continue;
                                } else {
                                    print_r("crawal fail in post" . $link);
                                }
                            }
                        }
                    }
                }catch(\Exception $e){
                    Log::error($e->getMessage());
                    continue;
                }
            }
            print_r('Crawal total : ' . $count);
            Log::info('Crawal total : ' . $count);
            return true;
        } catch (\Throwable $th) {
            Log::error($th);
            return false;
        }
    }
}

if (!function_exists('crawalForex')) {
    function crawalForex($forexRepo)
    {
        try {
            $crawler = GoutteFacade::request('GET', "https://tygia.com.vn/ngoai-hoi/");
            $count_create = 0;
            $count_update = 0;
            for ($i = 1; $i <= 50; $i++) {
                $iframe = null;
                $key = ["sort_name", "name", "price", "ratio", "chg", "bid", "ask", "top", "bottom", "evaluate"];
                $url_detail =  $crawler->filter(".forex-table tbody tr:nth-child(" . $i . ") td:nth-child(1) a")->first()->attr('href');
                // if ($url_detail) {
                //     $detail = GoutteFacade::request('GET', $url_detail);
                //     //iframe
                //     $iframe = $detail->filter("#tygia_livechart>iframe")->first()->attr('src');
                //     if (!$iframe) {
                //         $iframe = null;
                //     }
                // }
                //sort name
                $sort_name = $crawler->filter(".forex-table tbody tr:nth-child(" . $i . ") td:nth-child(1) a")->first()->text();
                if (!$sort_name) {
                    $sort_name = null;
                }

                //name
                $name = $crawler->filter(".forex-table tbody tr:nth-child(" . $i . ") td:nth-child(1) small")->first()->text();
                if (!$name) {
                    $name = null;
                }

                $data['sort_name'] = $sort_name;
                $data['name'] = $name;
                $data['iframe'] = $iframe;

                $data['status'] = STATUS_ACTIVE;
                for ($j = 2; $j <= 9; $j++) {
                    $data_get = $crawler->filter(".forex-table tbody tr:nth-child(" . $i . ") td:nth-child(" . $j . ")")->first()->text();
                    if (!$data_get) {
                        $data_get = null;
                    }
                    $data[$key[$j]] = $data_get;
                }
                // dd($data);
                $forex = $forexRepo->where('sort_name', $data['sort_name'])->first();
                if (!$forex) {
                    $data_create = $forexRepo->create($data);
                    $count_create++;
                } else {
                    $data_update = $forex->update($data);
                    $count_update++;
                }
            }
            print_r('Create Forex total : ' . $count_create);
            print_r('Update Forex total : ' . $count_update);
            Log::info('Create Forex total : ' . $count_create);
            Log::info('Update Forex total : ' . $count_update);
            return true;
        } catch (\Throwable $th) {
            print_r('ERROR : ' . $th->getMessage());
            Log::error($th);
            return false;
        }
    }
}

if (!function_exists('crawalVirtualMoney')) {
    function crawalVirtualMoney($virtualMoneyRepo)
    {
        try {
            $crawler = GoutteFacade::request('GET', "https://tygia.com.vn/tien-dien-tu/");
            $count_create = 0;
            $count_update = 0;
            for ($i = 1; $i <= 50; $i++) {
                $iframe = null;
                $key = ["image", "", "name", "price", "ratio", "capital", "transaction"];
                // $url_detail =  $crawler->filter(".tygia-table tbody tr:nth-child(" . $i . ") td:nth-child(2) a")->first()->attr('href');
                // if ($url_detail) {
                //     $detail = GoutteFacade::request('GET', $url_detail);
                //     //iframe
                //     $iframe = $detail->filter("#tygia_livechart>iframe")->first()->attr('src');
                //     if (!$iframe) {
                //         $iframe = null;
                //     }
                // }
                //image
                $image = $crawler->filter(".tygia-table tbody tr:nth-child(" . $i . ") td:nth-child(2)>span .lazy")->first()->attr("data-src");
                if (!$image) {
                    $image = null;
                }

                //name
                $name = $crawler->filter(".tygia-table tbody tr:nth-child(" . $i . ") td:nth-child(2) a span")->first()->text();
                if (!$name) {
                    $name = null;
                }

                $data['image'] = $image;
                $data['name'] = $name;
                $data['iframe'] = $iframe;
                $data['status'] = STATUS_ACTIVE;

                for ($j = 3; $j <= 6; $j++) {
                    $data_get = $crawler->filter(".tygia-table tbody tr:nth-child(" . $i . ") td:nth-child(" . $j . ")")->first()->text();
                    if (!$data_get) {
                        $data_get = null;
                    }
                    $data[$key[$j]] = $data_get;
                }

                $money = $virtualMoneyRepo->where('name', $data['name'])->first();
                if (!$money) {
                    $data_create = $virtualMoneyRepo->create($data);
                    $count_create++;
                } else {
                    $data_update = $money->update($data);
                    $count_update++;
                }
            }
            print_r('Create money total : ' . $count_create);
            print_r('Update money total : ' . $count_update);
            Log::info('Create money total : ' . $count_create);
            Log::info('Update money total : ' . $count_update);
            return true;
        } catch (\Throwable $th) {
            print_r('ERROR MONEY : ' . $th->getMessage());
            Log::error($th);
            return false;
        }
    }
}


if (!function_exists('crawalDividend')) {
    function crawalDividend($dividendRepo)
    {
        try {
            $crawler = GoutteFacade::request('GET', "https://airtable.com/embed/shrU5T1vkVQu48bOO/tblSZhQnx7HmZebrv?backgroundColor=pinkLight");
            $count_create = 0;
            $count_update = 0;
            for ($i = 1; $i <= 50; $i++) {
                $key = ["company_name", "notification_date", "effective_date", 'value', "unit", 'price', "ratio", "note"];
                //name
                $data['status'] = STATUS_ACTIVE;
                $data['note'] = null;

                for ($j = 1; $j <= 7; $j++) {

                    $data_get = $crawler->filter(".dataRightPaneInnerContent")->first()->text();
                    if (!$data_get) {
                        $data_get = null;
                    }
                    $data[$key[$j]] = $data_get;
                }
                $dividend = $dividendRepo->where('company_name', $data['company_name'])->first();
                if (!$dividend) {
                    $data_create = $dividendRepo->create($data);
                    $count_create++;
                } else {
                    $data_update = $dividendRepo->update($data);
                    $count_update++;
                }
            }

            print_r('Create dividend total : ' . $count_create);
            print_r('Update dividend total : ' . $count_update);
            Log::info('Create dividend total : ' . $count_create);
            Log::info('Update dividend total : ' . $count_update);
            return true;
        } catch (\Throwable $th) {
            print_r('ERROR dividend : ' . $th->getMessage());
            Log::error($th);
            return false;
        }
    }
}

if (!function_exists('getSymbolSidebar')) {

    function getSymbolSidebar()
    {
        $listSymbol = Symbol::where('status', STATUS_ACTIVE)->take(20)->get();

        return $listSymbol;
    }
}

if (!function_exists('getSymbols')) {

    function getSymbols()
    {
        $listSymbol = Symbol::where('status', STATUS_ACTIVE)->get();

        return $listSymbol;
    }
}
