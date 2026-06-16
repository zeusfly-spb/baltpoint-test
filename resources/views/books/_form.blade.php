<label for="author_id">Автор</label>
<select id="author_id" name="author_id" required>
    <option value="">— выберите —</option>
    @foreach ($authors as $author)
        <option value="{{ $author->id }}" @selected(old('author_id', optional($book)->author_id) == $author->id)>
            {{ $author->name }}
        </option>
    @endforeach
</select>

<label for="title">Название</label>
<input id="title" type="text" name="title" value="{{ old('title', optional($book)->title) }}" required>

<label for="year">Год</label>
<input id="year" type="number" name="year" value="{{ old('year', optional($book)->year) }}" min="1000" max="2100">

<label for="description">Описание</label>
<textarea id="description" name="description" rows="4">{{ old('description', optional($book)->description) }}</textarea>
