<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $instructor = "Humair";
        $number = 1;
        return view('blog', compact('instructor', 'number'));
    }

    public function layout()
    {
        return view('layout.masterLayout');
    }

    public function createBlog()
    {
        return view('blog.createBlog');
    }

    public function addNewBlog(Request $request)
    {
        Blog::create([
            'name'  => $request->name,
            'email' => $request->email,
            'desc'  => $request->desc,
        ]);

        return redirect('/')->with('message', 'Blog added successfully');
    }

    public function editBlog($id){
        $blog = Blog::find($id);
        // echo $blog->name;
        // die();

        return view('blog.editBlog', compact('blog'));
    }


    public function updateBlog(Request $request, $id){
        $blog = Blog::where('id', '=', $id)->update([
            'name'  => $request->name,
            'email' => $request->email,
            'desc'  => $request->desc,
        ]);
        return redirect('/')->with('message', 'Blog updated successfully with changes!!!');
    }

    public function deleteBlog($id){
        $blog = Blog::where('id', '=', $id)->delete();
        $message = 'Blog deleted successfully!!!';
        return redirect()->back()->with('message', $message);
    }


    public function viewBlogData($id){
        $blog = Blog::find($id);

        return view('blog.showData', compact('blog'));
    }
}
