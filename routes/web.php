<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('index'); });
Route::get('/about', function () { return view('about'); });

Route::get('/factory-excellence', function () { return view('factory-excellence'); });
Route::get('/csr', function () { return view('csr'); });
Route::get('/careers', function () { return view('careers'); });
Route::get('/contact', function () { return view('contact'); });
Route::get('/privacy', function () { return view('privacy'); });
Route::get('/terms', function () { return view('terms'); });
Route::get('/faq', function () { return view('faq'); });
Route::get('/shipping', function () { return view('shipping'); });
Route::get('/warranty', function () { return view('warranty'); });
Route::get('/care-guide', function () { return view('care-guide'); });
Route::get('/blog', function () {
    $posts = \App\Models\Post::where('is_published', true)->orderBy('published_at', 'desc')->get();
    if ($posts->isEmpty()) {
        $posts = \App\Models\Post::orderBy('created_at', 'desc')->get();
    }
    return view('blog', compact('posts'));
})->name('blog.index');
Route::get('/blog/{slug}', function ($slug) {
    $post = \App\Models\Post::where('slug', $slug)->firstOrFail();
    return view('blog-details', compact('post'));
})->name('blog.show');
Route::get('/blog-details', function () {
    $latest = \App\Models\Post::where('is_published', true)->orderBy('published_at', 'desc')->first() 
              ?? \App\Models\Post::orderBy('created_at', 'desc')->first();
    if ($latest) {
        return redirect()->route('blog.show', $latest->slug);
    }
    return redirect()->route('blog.index');
});
Route::get('/infrastructure', function () { return view('infrastructure.index'); });
Route::get('/infrastructure/unit-details', function () { return view('infrastructure.unit-details'); });

Route::post('/enquiries', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:255',
        'country' => 'nullable|string|max:255',
        'message' => 'nullable|string',
    ]);

    \App\Models\Enquiry::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'country' => $request->country,
        'message' => $request->message,
        'status' => 'New'
    ]);

    if ($request->ajax() || $request->wantsJson()) {
        return response()->json(['success' => true, 'message' => 'Your enquiry has been sent successfully!']);
    }

    return back()->with('success', 'Your enquiry has been sent successfully!');
});
