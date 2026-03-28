<form action="{{ route('books.store') }}" method="POST" dir="rtl">
    @csrf
    العنوان: <input type="text" name="title" required><br>
    المؤلف: <input type="text" name="author" required><br>
    السنة: <input type="number" name="year_published" required><br>
    <button type="submit">حفظ الكتاب</button> </form>