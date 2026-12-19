@csrf
<label for="name">Name</label>
<input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $user->name ?? '') }}">
@error('name')<p class="error">{{ $message }}</p>@enderror

<label for="email">Email</label>
<input id="email" name="email" type="email" required maxlength="255" value="{{ old('email', $user->email ?? '') }}">
@error('email')<p class="error">{{ $message }}</p>@enderror

<label for="password">Password {{ isset($user) ? '(leave blank to keep current)' : '' }}</label>
<input id="password" name="password" type="password" {{ isset($user) ? '' : 'required' }} minlength="8">
@error('password')<p class="error">{{ $message }}</p>@enderror

<label for="password_confirmation">Confirm password</label>
<input id="password_confirmation" name="password_confirmation" type="password" {{ isset($user) ? '' : 'required' }}>
<p><button class="btn" type="submit">{{ isset($user) ? 'Save changes' : 'Create user' }}</button></p>
