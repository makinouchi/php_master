<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sample</title>
</head>
<body>
    <h1>こんにちは！</h1>
    {{-- <ul>
        <li>今日はいい天気です</li>
        <li><?php echo htmlspecialchars($test); ?></li>
        <!-- blade構文 -->
        <li>{{ $test }}</li>
    </ul> --}}
    {{-- <ul>
        @if ($number === 10)
            <li>10です</li>
        @elseif ($number === 20)
            <li>20です</li>
        @else
            <li>10以外</li>
        @endif
    </ul> --}}
    {{-- <ul>
        @for($i=0; $i < 10; $i++)
            <li>{{ $i }}回目です</li>
        @endfor
    </ul> --}}
    {{-- <ul>
        @while($count < 10)
            <li>{{$count ++ }}回目です！</li>
        @endwhile
    </ul> --}}
    <ul>
        @foreach($names as $name)
            <li>{{ $name }}</li>
        @endforeach
    </ul>
    <ul>
        @empty($records)
        <li>中身は空です</li>
        @endempty
    </ul>
    <ul>
        @forelse($names as $name)
            <li>{{ $name }}</li>
        @empty
            <li>中身は空です</li>
        @endforelse
    </ul>

</body>
</html>
