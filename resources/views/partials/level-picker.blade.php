<div class="form-row">
    <label>{{ __('Syllabus') }}
        <select name="curriculum" data-curriculum required>
            @foreach (config('akili.curricula') as $key => $curriculum)<option value="{{ $key }}" @selected(old('curriculum', $user->curriculum ?? 'necta') === $key)>{{ $curriculum['name'] }}</option>@endforeach
        </select>
    </label>
    <label>{{ __('Class') }}
        <select name="level" data-level required>
            @foreach (config('akili.curricula') as $key => $curriculum)
                <optgroup label="{{ $curriculum['name'] }}" data-for="{{ $key }}">
                    @foreach ($curriculum['levels'] as $level => [$label])<option value="{{ $level }}" @selected(old('level', $user->level ?? 'form1') === $level)>{{ __($label) }}</option>@endforeach
                </optgroup>
            @endforeach
        </select>
    </label>
</div>
