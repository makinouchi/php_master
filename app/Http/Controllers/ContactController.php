<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactSendmail;
use App\Models\Post;

class ContactController extends Controller
{
    public function contact () {
        return view('contact.contact');
    }

    public function confirm(Request $request) {

        // 入力チェック。requiredは必須。 emailはメール形式
        // 左辺はnameの値となっている
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'title' => 'required',
            'body' => 'required',
        ]);

        $contacts = $request->all();

        // 確認画面を呼び出している
        return view('contact.confirm', [
        'contacts' => $contacts,
        ]);
    }

    public function thanks(Request $request) {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'title' => 'required',
            'body' => 'required'
        ]);

        // アクションのデータをとってくる.
        $action = $request->input('action');
        // アクション以外の属性のデータをとる
        $content = $request->except('action');

        if($action !== 'submit'){
            return redirect()
                ->route('contact.contact')
                ->withInput($content);
        } else {
            // 指定したメールアドレスに送信
            \Mail::to($content['email'])->send(new ContactSendmail($content));
            // 自分のメールアドレスにも送信
            //\Mail::to('exsample@exsample.com')->send(new ContactSendmail($content));

            // 二重送信防止。サーバー上と同じトークンを保持。そこと比較。再送信はトークンが一致しない
            $request->session()->regenerateToken();

            return view('contact.thanks');
        }
    }

    public function bbs() {

        // $posts = Post::all();
        $posts = Post::latest()->get();

        return view('bbs')->with(['posts' => $posts]);
    }

    public function create(Request $request) {

        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ], [
            'title.required' => 'タイトルを入力してください',
            'content.required' => '本文を入力してください',
        ]);


        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();


        return redirect()
            ->route('bbs.index');
    }

    public function edit($id) {

        $posts = Post::latest()->get();

        return view('edit')->with(['post' => $posts[$id]]);

    }

    public function update(Request $request, Post $post) {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ], [
            'title.required' => 'タイトルを入力してください',
            'content.required' => '本文を入力してください',
        ]);


        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();


        return redirect()
            ->route('bbs.index');
    }
    public function destroy($id) {

        $posts = Post::latest()->find($id);
        $posts->delete();

        return redirect()
            ->route('bbs.index');
    }
}
