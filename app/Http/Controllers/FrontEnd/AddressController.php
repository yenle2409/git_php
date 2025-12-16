<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\UsersAddress;
use App\City;
use App\District;
use Auth;

class AddressController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $addresses = UsersAddress::where('user_id', $user->id)
            ->orderBy('is_default', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(6);

        $cities = City::orderBy('name_city')->get();
        $districts = District::orderBy('name_district')->get();

        return view('FrontEnd.account_address', compact(
            'addresses',
            'cities',
            'districts'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'district' => 'required',
        ]);

        if ($request->is_default) {
            UsersAddress::where('user_id', Auth::id())
                ->update(['is_default' => 0]);
        }

        UsersAddress::create([
            'user_id' => Auth::id(),
            'receiver_name' => $request->receiver_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'ward' => $request->ward,
            'district' => $request->district,
            'city' => $request->city,
            'is_default' => $request->is_default ? 1 : 0,
        ]);

        return back()->with('success', 'Đã thêm địa chỉ');
    }

    public function update(Request $request, $id)
    {
        $address = UsersAddress::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        if ($request->is_default) {
            UsersAddress::where('user_id', Auth::id())
                ->update(['is_default' => 0]);
        }

        $address->update([
            'receiver_name' => $request->receiver_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'ward' => $request->ward,
            'district' => $request->district,
            'city' => $request->city,
            'is_default' => $request->is_default ? 1 : 0,
        ]);

        return back()->with('success', 'Đã cập nhật địa chỉ');
    }

    public function destroy($id)
    {
        UsersAddress::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Đã xoá địa chỉ');
    }
}
