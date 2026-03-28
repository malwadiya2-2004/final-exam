<a href="{{ route('books.create') }}">إضافة كتاب جديد</a>
<table border="1" style="width:100%; text-align:right;" dir="rtl">
    <tr><th>العنوان</th><th>المؤلف</th><th>السنة</th><th>العمليات</th></tr>
    @foreach($books as $book)
    <tr>
        <td>{{ $book->title }}</td><td>{{ $book->author }}</td><td>{{ $book->year_published }}</td>
        <td>
            <a href="{{ route('books.edit', $book->id) }}">تعديل</a> | <a href="{{ route('books.softDelete', $book->id) }}">حذف</a> </td>
    </tr>
    @endforeach
</table>