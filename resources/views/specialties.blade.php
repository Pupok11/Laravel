<fieldset>
<legend>Специализации</legend>
@foreach($services as $item)
<label class="row"><input type="checkbox" name="services[]" value="{{ $item->id }}" @checked(isset($master) && $master->services->contains($item))>{{ $item->name }}</label>
@endforeach
</fieldset>
