<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>{{ $election->title }} - Vote</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
    .box { max-width: 520px; margin: auto; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; }
    .btn { padding: .6rem 1rem; background:#2563eb; color:#fff; border:0; border-radius:6px; cursor:pointer; }
    .error { color:#b91c1c; margin:.25rem 0; font-size:.9rem; }
    .field { margin-bottom: .75rem;}
  </style>
</head>
<body>
  <div class="box">
    <h2>{{ $election->title }}</h2>
    <p><small>Open: {{ $election->starts_at }} — {{ $election->ends_at }}</small></p>

    @if ($errors->any())
      <div class="error">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('vote.store', $election) }}">
      @csrf
      <div class="field">
        <label>Student ID</label><br>
        <input name="student_id" value="{{ old('student_id') }}" required style="width:100%;padding:.5rem;border:1px solid #ccc;border-radius:6px;">
      </div>

      <div class="field">
        <label>Select your candidate</label><br>
        @foreach ($candidates as $c)
          <label style="display:block;margin:.25rem 0;">
            <input type="radio" name="candidate_id" value="{{ $c->id }}" required>
            {{ $c->name }}
          </label>
        @endforeach
      </div>

      <button class="btn">Submit Vote</button>
    </form>
  </div>
</body>
</html>
