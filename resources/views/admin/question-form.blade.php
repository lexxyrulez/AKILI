<div class="form-row form-row-3">
    <x-pick name="subject" :label="__('Subject')" :value="$question->subject ?? request('subject')" :options="array_map(fn ($text) => __($text), \App\Support\Akili::subjectNames())" />
    <x-pick name="band" :label="__('Level')" :value="$question->band ?? 'lower'" :options="array_map(fn ($text) => __($text), config('akili.bands'))" />
    <x-field name="topic" :label="__('Topic')" :value="$question->topic ?? null" required maxlength="60" />
</div>
<x-field name="text" type="textarea" rows="2" :label="__('Question')" :value="$question->text ?? null" required maxlength="2000" />
<div class="form-row">
    @foreach (range(0, 3) as $i)
        <label>{{ __('Answer') }} {{ 'ABCD'[$i] }}<input name="options[]" value="{{ old('options.'.$i, $question->options[$i] ?? '') }}" required maxlength="300"></label>
    @endforeach
</div>
<x-pick name="answer" :label="__('The right answer')" :value="$question->answer ?? 0" :options="['A', 'B', 'C', 'D']" />
<x-field name="explanation" :label="__('Explanation')" :hint="__('optional, shown after answering')" :value="$question->explanation ?? null" maxlength="500" />
