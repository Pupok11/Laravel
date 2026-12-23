@foreach(['login'=>'Логин','full_name'=>'ФИО','phone'=>'Телефон','email'=>'Электронная почта','password'=>'Пароль','password_confirmation'=>'Повторите пароль'] as $key=>$label)
@continue(isset($loginOnly) && !in_array($key,['login','password']))
<label>{{ $label }}
<input name="{{ $key }}" type="{{ str_starts_with($key,'password')?'password':($key==='email'?'email':'text') }}"
 placeholder="{{ $key==='phone'?'8(999)123-45-67':'' }}" value="{{ str_starts_with($key,'password')?'':old($key) }}" required>
@error($key)<span class="error">{{ $message }}</span>@enderror
</label>
@endforeach
