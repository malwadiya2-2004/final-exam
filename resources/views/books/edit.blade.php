<form action="{{ route('books.update', $book->id) }}" method="POST" dir="rtl">
    @csrf @method('PUT')
    العنوان: <input type="text" name="title" value="{{ $book->title }}"><br>
    المؤلف: <input type="text" name="author" value="{{ $book->author }}"><br>
    السنة: <input type="number" name="year_published" value="{{ $book->year_published }}"><br>
    <button type="submit">تحديث</button>
</form>