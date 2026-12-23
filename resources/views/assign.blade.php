@if($job->status->value==='New')
<form class="gridform mt-4" method="post" action="/admin/applications/{{ $job->id }}/assign">
@csrf
@method('PATCH')
<label>Исполнитель<select name="master_id" required>
<option value="">Выберите мастера</option>
@foreach($masters->where('is_active',true) as $master)
<option value="{{ $master->id }}">{{ $master->full_name }}</option>
@endforeach
</select></label>
<button>Назначить мастера</button>
</form>
@elseif($job->status->value!=='Completed')
<form class="gridform mt-4" method="post" action="/admin/applications/{{ $job->id }}/status">
@csrf
@method('PATCH')
<label>Действие<select name="status">
@if($job->status->value==='Assigned')
<option value="InProgress">Взять в работу</option>
<option value="New">Снять мастера</option>
<option value="Completed">Закрыть с комментарием</option>
@else
<option value="Completed">Завершить</option>
@endif
</select></label>
<label>Комментарий<input name="comment"></label>
<button>Сохранить</button>
</form>
@endif
