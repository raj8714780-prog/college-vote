<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Thanks - {{ $election->title }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
    .box { max-width: 520px; margin: auto; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Thanks! Your vote was recorded.</h2>
    <p>Quick tally:</p>
    <ul>
      @foreach($candidates as $c)
        <li>{{ $c->name }} — {{ $c->votes }} vote(s)</li>
      @endforeach
    </ul>
    <p><a href="{{ route('vote.show', $election) }}">Back</a></p>
  </div>
</body>
</html>
