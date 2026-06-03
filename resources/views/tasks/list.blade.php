@extends('app')

@section('content')
<button class="btn btn-sm btn-primary"><a class="btn btn-sm btn-primary" href="{{ route('tasks.create') }}">Create Task</a></button>
<table class="table table-striped" id="tasks-table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Status</th>
            <th scope="col">Assigned Users</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this task?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
    $(document).ready(function() {
        fetchTasks();

        function fetchTasks() {
            $.ajax({
                url: "{{ route('tasks.index') }}",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    console.log(response.tasks)
                    let rows = '';
                    let i = 1;
                    response.forEach(task => {
                        rows += `
                    <tr>
                        <td>${ i }</td>
                        <td>${ task.title }</td>
                        <td>${ task.description }</td>
                        <td>${ task.status }</td>
                        <td>${ task.assigned_to }</td>
                        <td>
                            <a href="/task/edit/${task.id}" class="btn btn-sm btn-primary">Edit</a>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${task.id}">Delete</button>
                        </td>
                    </tr>
                    `;
                        i++;
                    });
                    $('#tasks-table tbody').html(rows);
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        $(document).on('click', '.btn-delete', function() {
            const taskId = $(this).data('id');
            $('#deleteForm').attr('action', `/task/delete/${taskId}`);
            $('#deleteModal').modal('show');
        })
    })
</script>

@endsection