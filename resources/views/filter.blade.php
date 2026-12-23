<form class="gridform">
@if(isset($masters))
<label>С даты<input name="from" type="date" value="{{ request('from') }}"></label>
<label>По дату<input name="to" type="date" value="{{ request('to') }}"></label>
@foreach(['service_id'=>['Услуга',$services],'master_id'=>['Мастер',$masters],'user_id'=>['Клиент',$clients]] as $key=>[$title,$items])
<label>{{ $title }}<select name="{{ $key }}">
<option value="">Все</option>
@foreach($items as $item)
<option value="{{ $item->id }}" @selected(request($key)==$item->id)>{{ $item->full_name ?? $item->name }}</option>
@endforeach
</select></label>
@endforeach
@endif
<label>Статус<select name="status">
<option value="">Все статусы</option>
@foreach(App\Enums\ApplicationStatus::cases() as $status)
<option value="{{ $status->value }}" @selected(request('status')===$status->value)>{{ $status->label() }}</option>
@endforeach
</select></label>
<button class="secondary">Применить фильтры</button>
<a href="{{ url()->current() }}">Сбросить</a>
</form>
