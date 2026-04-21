<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class BannerController extends Controller
{
    public function edit() {
        $banner = Banner::latest()->firstOrFail();;

        return view('admin.banner', compact('banner'));
    }

    public function update(Request $request) {

        $filename = $request->banner;

        if($request->file('image')) {
            $image = $request->file('image');
            $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $path = public_path('/upload/banner/');
            $image->move($path, $filename);
            $url = $path.'/'.$filename;
            $manager = new ImageManager(new Driver());
            $img = $manager->decode($url);
            $img->resize(306,618)->save($url);

            if(file_exists($path.$request->banner)) {
                @unlink($path.$request->banner);
            }
        }

        Banner::find($request->id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'link_text' => $request->link_text,
            'image' => $filename
        ]);

        $notification = array(
            'message' => 'Banner has been updated.',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
