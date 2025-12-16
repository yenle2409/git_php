<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Contact; 
use App\Mail\SendContactMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Hiển thị trang Liên hệ.
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('FrontEnd.contact');
    }

    /**
     * Xử lý gửi Form Liên hệ.
     * Lưu dữ liệu vào CSDL và Gửi Email.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function form(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255', 
            'subject' => 'required|max:255', 
            'content' => 'required',
        ]);

        try {
            Contact::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'subject' => $validatedData['subject'], 
                'content' => $validatedData['content'],
            ]);

            Mail::to(env('MAIL_TO_CONTACT', 'angoc9102003@gmail.com'))->send(
                new SendContactMail(
                    $validatedData['name'],
                    $validatedData['email'],
                    $validatedData['subject'], 
                    $validatedData['content']
                )
            );

            return redirect('/contact')->with('success', 'Gửi liên hệ thành công. Nhân viên sẽ phản hồi bạn sớm nhất.');

        } catch (\Exception $e) {
            return redirect('/contact')->with('error', 'Có lỗi xảy ra trong quá trình gửi liên hệ. Vui lòng thử lại sau.');
        }
    }
}