<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Database table မရှိသေးရင် သို့မဟုတ် Data မရှိသေးရင် အောက်ပါအတိုင်း ဖွင့်ကြည့်နိုင်ပါတယ်
        return view('frontend.blog');

        // နောက်ပိုင်း Blog table က Data တွေ ဆွဲထုတ်မယ့်အခါ အောက်ပါအတိုင်း ပြောင်းသုံးနိုင်ပါတယ်
        // $blogs = Blog::latest()->paginate(6);
        // return view('frontend.blog', compact('blogs'));
    }

    public function detail()
    {
        return view('frontend.blog-detail');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        //
    }
}
