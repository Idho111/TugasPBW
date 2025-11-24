<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
    <link rel="stylesheet" type="text/css" href="assets/style.css">
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Fungsi untuk memuat semua todo dari API
            function loadTodos() {
                $.get('api.php?action=list', function(data) {
                    var todoList = $('#todo-list');
                    todoList.empty();

                    // Iterasi data dan membangun list item
                    data.forEach(function(todo) {
                        var li = $('<li>').text(todo.task);
                        
                        // Menampilkan tombol 'Mark as completed' hanya jika belum selesai
                        if (!todo.is_completed) {
                            li.append(' <a href="#" class="complete" data-id="' + todo.id + '">Mark as completed</a>');
                        }
                        
                        // Menambahkan tombol 'Delete'
                        li.append(' <a href="#" class="delete" data-id="' + todo.id + '">Delete</a>');
                        
                        todoList.append(li);
                    });
                });
            }
            // End of loadTodos function

            // Add todo
            // Fungsi untuk menambahkan todo baru
            $('#add-form').submit(function(e) {
                e.preventDefault();
                var task = $('#task').val();
                
                // Mengirim data menggunakan POST
                $.post('api.php?action=add', JSON.stringify({task: task}), function() {
                    $('#task').val(''); // Kosongkan input
                    loadTodos(); // Muat ulang daftar
                });
            });
            // End of Add todo handler

            // Complete todo
            // Fungsi untuk menandai todo sebagai selesai
            $(document).on('click', '.complete', function(e) {
                e.preventDefault(); // Mencegah default action link
                var id = $(this).data('id');
                
                // Mengirim request PUT
                $.ajax({
                    url: 'api.php?action=complete',
                    type: 'PUT',
                    data: JSON.stringify({id: id}),
                    success: loadTodos // Muat ulang daftar jika sukses
                });
            });
            // End of Complete todo handler

            // Delete todo
            // Fungsi untuk menghapus todo
            $(document).on('click', '.delete', function(e) {
                e.preventDefault(); // Mencegah default action link
                var id = $(this).data('id');
                
                // Mengirim request DELETE
                $.ajax({
                    url: 'api.php?action=delete',
                    type: 'DELETE',
                    data: JSON.stringify({id: id}),
                    success: loadTodos // Muat ulang daftar jika sukses
                });
            });
            // End of Delete todo handler

            // Initial load
            // Memuat todos pada inisialisasi awal
            loadTodos();
        });
    </script>
</head>
<body>
    <h1>Todo List</h1>
    
    <ul id="todo-list"></ul> <form id="add-form">
        <input type="text" id="task" placeholder="New Task"> <button type="submit">Add</button> </form>
</body>
</html>