<form method="post" action="/session/name">
    @csrf
    <input name="name" value="{{ old('name', session('demo_name')) }}" required maxlength="80">
    <button type="submit">Save</button>
</form>
