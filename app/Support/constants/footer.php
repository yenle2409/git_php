<?php
use App\Models\Categorie;
use Illuminate\Support\Facades\Config;

if (!function_exists('get_category')) {
    /**
     * Get public url of the file that is stored on S3
     *
     * @param string $filePath
     * @param int $minutes
     * @return string
     */
    function get_category(): ?array
    {
        $result = [];
        $base_url = env('APP_URL','');
        $categories = Categorie::where('status', ACTIVE)->where('parent_id',null)->get();
        foreach($categories as $value){
            $result[$base_url.'/danh-muc/'.$value->slug] = $value->name;
        }
        return $result;
    }
}

?>
