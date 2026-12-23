<form class="gridform">
<label>Статус<select name="status">
<option value="">Все статусы</option>
@foreach(App\Enums\ApplicationStatus::cases() as $status)
<option value="{{ $status->value }}" @selected(request('status')===$status->value)>{{ $status->label() }}</option>
@endforeach
</select></label>
<button class="secondary">Применить фильтры</button>
<a href="{{ url()->current() }}">Сбросить</a>
</form>
