<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reviews = Review::latest()->get();
        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.reviews.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $image = $request->file('photo');
        $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        $path = public_path('/upload/reviews/');
        $image->move($path, $filename);
        $url = $path.'/'.$filename;
        $manager = new ImageManager(new Driver());
        $img = $manager->decode($url);
        $img->resize(60,60)->save($url);

        Review::create([
            'name' => $request->name,
            'position' => $request->position,
            'message' => $request->message,
            'image' => $filename,
            'rate' => $request->rate
        ]);

        $notification = array(
            'message' => 'Review has been added.',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.reviews.index')->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $review = Review::find($id);
        return view('admin.reviews.edit', compact('review'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $filename = $request->image;

        if($request->file('photo')) {
            $image = $request->file('photo');
            $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $path = public_path('/upload/reviews/');
            $image->move($path, $filename);
            $url = $path.'/'.$filename;
            $manager = new ImageManager(new Driver());
            $img = $manager->decode($url);
            $img->resize(60,60)->save($url);
        }

        Review::find($request->id)->update([
            'name' => $request->name,
            'position' => $request->position,
            'message' => $request->message,
            'image' => $filename,
            'rate' => $request->rate
        ]);

        $notification = array(
            'message' => 'Review has been updated.',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.reviews.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $review = Review::find($id);
        $path = public_path('upload/reviews/'.$review->image);
        unlink($path);

        $review->delete();

        $notification = array(
            'message' => 'Review has been updated.',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
