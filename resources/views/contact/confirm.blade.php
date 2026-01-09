
@extends('layouts.contact')

@section('title')
入力確認
@endsection

@section('body')
<h1>Contact Form</h1>
<form method="POST" action="{{ route('contact.thanks') }}">
    @csrf

  <div class="item">
    <label>名前</label>
    <p>{{ $contacts['name'] }}</p>
    <input name="name" type="hidden" value="{{ $contacts['name'] }}">

  </div>
  <div class="item">
    <label>メールアドレス</label>
    <p>{{ $contacts['email'] }}</p>
    <input name="email" type="hidden" value="{{ $contacts['email'] }}">

  </div>
  <div class="item">
    <label>タイトル</label>
    <p>{{ $contacts['title'] }}</p>
    <input name="title" type="hidden" value="{{ $contacts['title'] }}">

  </div>
  <div class="item">
    <label>お問い合わせ内容</label>
    <p>{!! nl2br(e($contacts['body'])) !!}</p>
    <input name="body" type="hidden" value="{{ $contacts['body'] }}">

  </div>
  <div class="item">
    <!-- valueの値で遷移している -->
    <button type="submit" name="action" value="back">入力内容修正</button>
    <button type="submit" name="action" value="submit">送信する</button>
  </div>
</form>
@endsection
