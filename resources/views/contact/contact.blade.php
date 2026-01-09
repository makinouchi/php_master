@extends('layouts.contact')

@section('title')
問い合わせフォーム
@endsection

@section('body')
<h1>Contact Form</h1>
<!-- 名前指定 -->
<form method="POST" action="{{ route('contact.confirm') }}">
    @csrf

  <div class="item">
    <label>名前</label>
    <!-- oldで前回入力内容を表示 -->
    <input name="name" type="text" value="{{ old('name') }}">
    <!-- 入力チェックエラー。ララベルのエラー内容を表示できる -->
    @if ($errors->has('name'))
    <p class="error-message">{{ $errors->first('name') }}</p>
    @endif
  </div>
  <div class="item">
    <label>メールアドレス</label>
    <input name="email" type="text" value="{{ old('email') }}">
    @if ($errors->has('email'))
    <p class="error-message">{{ $errors->first('email') }}</p>
    @endif
  </div>
  <div class="item">
    <label>タイトル</label>
    <input name="title" type="text" value="{{ old('title') }}">
    @if ($errors->has('title'))
    <p class="error-message">{{ $errors->first('title') }}</p>
    @endif
  </div>
  <div class="item">
    <label>お問い合わせ内容</label>
    <textarea name="body">{{ old('body') }}</textarea>
    @if ($errors->has('body'))
    <p class="error-message">{{ $errors->first('body') }}</p>
    @endif
  </div>
  <div class="item">
    <button type="submit">入力内容確認</button>
  </div>
</form>
@endsection
