@php $book = $book ?? null; @endphp

@if ($errors->any())
    <div class="alert-error">Please fix the errors below.</div>
@endif

<label for="title">Book title</label>
<input type="text" id="title" name="title" value="{{ old('title', $book?->title) }}" maxlength="255" required>
@error('title') <p class="error">{{ $message }}</p> @enderror

<label for="author">Author</label>
<input type="text" id="author" name="author" value="{{ old('author', $book?->author) }}" maxlength="255" required>
@error('author') <p class="error">{{ $message }}</p> @enderror

<label for="isbn">ISBN <span class="optional">(optional)</span></label>
<input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book?->isbn) }}" maxlength="20" inputmode="numeric" placeholder="e.g. 9780132350884">
@error('isbn') <p class="error">{{ $message }}</p> @enderror

<label for="condition">Condition</label>
<select id="condition" name="condition" required>
    <option value="">Choose condition</option>
    @foreach (\App\Models\Book::CONDITIONS as $value => $label)
        <option value="{{ $value }}" @selected(old('condition', $book?->condition) === $value)>{{ $label }}</option>
    @endforeach
</select>
@error('condition') <p class="error">{{ $message }}</p> @enderror

<label>Listing type</label>
<div class="radio-group">
    @foreach (\App\Models\Book::LISTING_TYPES as $value => $label)
        <label class="radio">
            <input type="radio" name="listing_type" value="{{ $value }}"
                @checked(old('listing_type', $book?->listing_type ?? 'sell') === $value)>
            {{ $label }}
        </label>
    @endforeach
</div>
@error('listing_type') <p class="error">{{ $message }}</p> @enderror

<div id="price-field">
    <label for="price">Price (Rs)</label>
    <input type="number" id="price" name="price" min="0" max="100000" step="1"
        value="{{ old('price', $book?->price ? (int) $book->price : '') }}">
    @error('price') <p class="error">{{ $message }}</p> @enderror
</div>

<label for="description">Description <span class="optional">(optional)</span></label>
<textarea id="description" name="description" rows="4" maxlength="1000" placeholder="e.g. Some highlighting inside, cover in good shape.">{{ old('description', $book?->description) }}</textarea>
@error('description') <p class="error">{{ $message }}</p> @enderror

<label for="image">Book photo <span class="optional">(optional)</span></label>
@if ($book?->image)
    <img src="{{ asset('storage/' . $book->image) }}" alt="Current photo" class="current-image">
    <p class="hint">Upload a new photo to replace this one.</p>
@endif
<input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
<p class="hint">JPG, PNG or WEBP, up to 2 MB.</p>
@error('image') <p class="error">{{ $message }}</p> @enderror