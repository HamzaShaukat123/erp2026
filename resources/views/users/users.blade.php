@include('../layouts.header')
    <style>
        /* Circle styles */
        .status-circle {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px; /* Spacing between circle and username */
        }

        /* Green circle for active/logged-in users */
        .green-circle {
            background-color: green;
        }

        /* Gray circle for inactive/not logged-in users */
        .gray-circle {
            background-color: lightgray;
        }
    </style>
	<body>
		<section class="body">
        @include('layouts.homepageheader')
			<div class="inner-wrapper cust-pad">
				@include('layouts.leftmenu')
				<section role="main" class="content-body">
                    <div class="row">
                        <div class="col">
                            <section class="card">
                                <header class="card-header" style="display:flex;justify-content:space-between">
                                    <h2 class="card-title mb-2">All Users</h2>
                                    <div class="card-actions">
                                        <button type="button" class="modal-with-form btn btn-danger" href="#RegDevices" onclick="getRegDevices()"> <i class="fa fa-desktop"></i> Registered Devices</button>
                                        <button type="button" class="modal-with-form btn btn-primary" href="#addModal"> <i class="fas fa-plus"></i> New User</button>
                                    </div>
                                </header>
                                <div class="card-body">
                                    <div class="modal-wrapper">
                                        <table class="table table-bordered table-striped mb-0" id="datatable-default">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Employee Name</th>
                                                    <th>Username</th>
                                                    <th>Role</th>
                                                    <th>CNIC</th>
                                                    <th>Address</th>
                                                    <th>Phone No.</th>
                                                    <th>Email</th>
                                                    <th>Doc.</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($users as $key => $row)
                                                    <tr>
                                                        <td>{{$row->id}}</td>
                                                        <td>
                                                            {{ $row->name }}
                                                            <span class="status-circle {{ $row->is_online ? 'green-circle' : 'gray-circle' }}" title="{{ $row->is_online ? 'Online' : 'Offline' }}"></span>
                                                        </td>
                                                        <td>{{$row->username}}</td>
                                                        <td>{{$row->role_name}}</td>
                                                        <td>{{$row->cnic_no}}</td>
                                                        <td>{{$row->address}}</td>
                                                        <td>{{$row->phone_no}}</td>
                                                        <td>{{$row->email}}</td>
                                                        <td><a class="mb-1 mt-1 me-1 modal-with-zoom-anim ws-normal" onclick="getAttachments({{$row->id}})" href="#attModal">View</a></td>
                                                        @if($row->status==1)
                                                        <td class="actions">
                                                            <a class="mb-1 mt-1 me-1 modal-with-zoom-anim ws-normal modal-with-form" title="Edit user" onclick="getUserDetails({{$row->id}})" href="#updateModal"><i class="fas fa-pencil-alt text-success"></i></a>
                                                            <a class="mb-1 mt-1 me-1 modal-with-zoom-anim ws-normal text-primary" title="Change login details" href="#updateCred" data-username="{{ $row->username }}" onclick="setUserCredID({{$row->id}}, this.dataset.username)"><i class="fa fa-user-lock"></i></a>
                                                            <a class="mb-1 mt-1 me-1 modal-with-zoom-anim ws-normal text-danger" title="Deactivate user" href="#deactivateUser" onclick="setDeactivateID({{$row->id}})"><i class="fa fa-times"></i></a>
                                                        </td>
                                                        @elseif($row->status==0)
                                                        <td class="actions">
                                                            <a class="mb-1 mt-1 me-1 modal-with-zoom-anim ws-normal text-success" title="Activate user" href="#activateUser" onclick="setActivateID({{$row->id}})"><i class="fa fa-user-check"></i></a>
                                                        </td>
                                                        @else
                                                        <td class="actions"></td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </section>
			</div>
		</section>

        <div id="deactivateUser" class="zoom-anim-dialog modal-block modal-block-danger mfp-hide">
            <form method="post" action="{{ route('deactivate-user') }}" class="js-lock-on-submit">
                @csrf
                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Deactivate User</h2>
                    </header>
                    <div class="card-body">
                        <div class="modal-wrapper">
                            <div class="modal-icon">
                                <i class="fas fa-question-circle"></i>
                            </div>
                            <div class="modal-text">
                                <p class="mb-0">Are you sure that you want to deactivate this user?</p>
                                <input type="hidden" name="deactivate_user" id="deactivate_user">
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-danger">Deactivate</button>
                                <button type="button" class="btn btn-default modal-dismiss">Cancel</button>
                            </div>
                        </div>
                    </footer>
                </section>
            </form>
        </div>

        <div id="activateUser" class="zoom-anim-dialog modal-block modal-block-primary mfp-hide">
            <form method="post" action="{{ route('activate-user') }}" class="js-lock-on-submit">
                @csrf
                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Activate User</h2>
                    </header>
                    <div class="card-body">
                        <div class="modal-wrapper">
                            <div class="modal-icon">
                                <i class="fas fa-question-circle"></i>
                            </div>
                            <div class="modal-text">
                                <p class="mb-0">Are you sure that you want to activate this user?</p>
                                <input type="hidden" name="activate_user" id="activate_user">
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary">Activate</button>
                                <button type="button" class="btn btn-default modal-dismiss">Cancel</button>
                            </div>
                        </div>
                    </footer>
                </section>
            </form>
        </div>

        <div id="attModal" class="zoom-anim-dialog modal-block modal-block-danger mfp-hide">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">All Attachments</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <table class="table table-bordered table-striped mb-0" id="attachments-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Attachment Path</th>
                                    <th>Download</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody id="acc_attachements">

                            </tbody>
                        </table>
                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-default modal-dismiss">Close</button>
                        </div>
                    </div>
                </footer>
            </section>
        </div>

        <div id="addModal" class="modal-block modal-block-primary mfp-hide">
            <section class="card">
                <form method="post" id="addForm" action="{{ route('new-user') }}" enctype="multipart/form-data" onkeydown="return event.target.tagName === 'TEXTAREA' || event.key != 'Enter';">
                    @csrf
                    <header class="card-header">
                        <h2 class="card-title">Add New User</h2>
                    </header>
                    <div class="card-body">
                        <div class="row form-group">
                            <div class="col-lg-6">
                                <label>Employee ID</label>
                                <input type="number" class="form-control" placeholder="User ID" name="user_id" disabled>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Date</label>
                                <input type="date" class="form-control" placeholder="Date" name="date" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Employee Name</label>
                                <input type="text" class="form-control" placeholder="Employee Name"  name="name" required>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Phone No.</label>
                                <input type="text" class="form-control"  placeholder="Phone No." name="phone_no">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Email Address</label>
                                <input type="email" class="form-control" placeholder="Email Address" name="email">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>CNIC No.</label>
                                <input type="text" class="form-control" placeholder="CNIC No." name="cnic_no">
                            </div>
                            <div class="col-lg-12 mb-2">
                                <label>Address</label>
                                <textarea class="form-control" rows="2" placeholder="Address" name="address"></textarea>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Picture</label>
                                <input type="file" class="form-control" name="att" accept="image/png, image/jpeg">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>CNIC Front</label>
                                <input type="file" class="form-control" name="cnic_front" accept="image/png, image/jpeg">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>CNIC Back</label>
                                <input type="file" class="form-control" name="cnic_back" accept="image/png, image/jpeg">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Role</label>
                                <select class="form-control" name="role_id" required>
                                    <option value="" selected disabled>Select User Role</option>
                                    @foreach ($roles as $key => $row)
                                        <option value="{{$row->id}}">{{$row->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Login Username</label>
                                <input type="text" class="form-control" placeholder="@username" name="username" autocomplete="off">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Login Password</label>
                                <input type="password" class="form-control" placeholder="password" name="password" autocomplete="new-password">
                            </div>
                        </div>
                        <div id="validationError"></div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary" id="addUserBtn">Add User</button>
                                <button type="button" class="btn btn-default modal-dismiss">Cancel</button>
                            </div>
                        </div>
                    </footer>
                </form>
            </section>
        </div>

        <div id="updateModal" class="modal-block modal-block-primary mfp-hide">
            <section class="card">
                <form method="post" id="updateForm" action="{{ route('update-user') }}" enctype="multipart/form-data" class="js-lock-on-submit" onkeydown="return event.target.tagName === 'TEXTAREA' || event.key != 'Enter';">
                    @csrf
                    <header class="card-header">
                        <h2 class="card-title">Update User</h2>
                    </header>
                    <div class="card-body">
                        <div class="row form-group">
                            <div class="col-lg-6">
                                <label>Employee ID</label>
                                <input type="number" class="form-control" placeholder="User ID" id="update_user_id" disabled>
                                <input type="hidden" class="form-control" name="update_user_id" id="show_update_user_id">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Date</label>
                                <input type="date" class="form-control" placeholder="Date" name="update_date" id="update_date">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Employee Name</label>
                                <input type="text" class="form-control" placeholder="Employee Name" id="update_emp_name" name="update_emp_name" required>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Phone No.</label>
                                <input type="text" class="form-control"  placeholder="Phone No." id="update_phone_no" name="update_phone_no">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Email Address</label>
                                <input type="email" class="form-control" placeholder="Email Address" id="update_email_add" name="update_email_add">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>CNIC No.</label>
                                <input type="text" class="form-control" placeholder="CNIC No." id="update_cnic_no" name="update_cnic_no">
                            </div>
                            <div class="col-lg-12 mb-2">
                                <label>Address</label>
                                <textarea class="form-control" rows="2" id="update_add" placeholder="Address" name="update_add"></textarea>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Picture</label>
                                <input type="file" class="form-control" name="update_att" accept="image/png, image/jpeg">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>CNIC Front</label>
                                <input type="file" class="form-control" name="update_cnic_front" accept="image/png, image/jpeg">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>CNIC Back</label>
                                <input type="file" class="form-control" name="update_cnic_back" accept="image/png, image/jpeg">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Role</label>
                                <select class="form-control" name="update_role" required id="update_role">
                                    <option value="" selected disabled>Select User Role</option>
                                    @foreach ($roles as $key => $row)
                                        <option value="{{$row->id}}">{{$row->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary">Update User</button>
                                <button type="button" class="btn btn-default modal-dismiss">Cancel</button>
                            </div>
                        </div>
                    </footer>
                </form>
            </section>
        </div>

        <div id="updateCred" class="modal-block modal-block-primary mfp-hide">
            <section class="card">
                <form method="post" action="{{ route('change-user-credentials') }}" class="js-lock-on-submit" onkeydown="return event.target.tagName === 'TEXTAREA' || event.key != 'Enter';">
                    @csrf
                    <header class="card-header">
                        <h2 class="card-title">Update User Login Details</h2>
                    </header>
                    <div class="card-body">
                        <div class="row form-group">
                            <div class="col-lg-6 mb-2">
                                <label>Username</label>
                                <input type="text" class="form-control" placeholder="username" id="update_user_username" name="update_user_username" autocomplete="off" required>
                                <input type="hidden" class="form-control" name="user_cred_id" id="user_cred_id">
                            </div>
                            <div class="col-lg-6 mb-2">
                                <label>Password</label>
                                <input type="password" class="form-control" placeholder="password" name="update_user_password" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary">Change Details</button>
                                <button type="button" class="btn btn-default modal-dismiss">Cancel</button>
                            </div>
                        </div>
                    </footer>
                </form>
            </section>
        </div>

        <div id="RegDevices" class="modal-block modal-block-danger mfp-hide">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">All Registered Devices</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <table class="table table-bordered table-striped mb-0" id="devices-table">
                            <thead>
                                <tr>
                                    <th>S No.</th>
                                    <th>User Name</th>
                                    <th>Device Name</th>
                                    <th>Browser</th>
                                    <th>Registration Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="regDevices">

                            </tbody>
                        </table>
                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-default modal-dismiss">Close</button>
                        </div>
                    </div>
                </footer>
            </section>
        </div>

        @include('../layouts.footerlinks')

        <script>
            function esc(v) {
                return String(v == null ? '' : v)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function csrfToken() {
                var meta = document.querySelector('meta[name="csrf-token"]');
                return meta ? meta.getAttribute('content') : '{{ csrf_token() }}';
            }

            $(document).ready(function () {

                // Simple forms: block double submit
                $('.js-lock-on-submit').on('submit', function () {
                    $(this).find('button[type="submit"]').prop('disabled', true);
                });

                // Add user: check the data on the server first, then submit the real form
                $('#addForm').on('submit', function (e) {
                    e.preventDefault();

                    var form = this;
                    var $btn = $('#addUserBtn');
                    var $errors = $('#validationError');

                    $errors.empty();
                    $btn.prop('disabled', true);

                    $.ajax({
                        type: 'POST',
                        url: '/user/create/validate',
                        data: $(form).serialize(),
                        success: function () {
                            form.submit(); // button stays locked while the page reloads
                        },
                        error: function (xhr) {
                            $btn.prop('disabled', false);

                            var json = xhr.responseJSON;
                            if (json && json.errors) {
                                $.each(json.errors, function (field, messages) {
                                    $.each(messages, function (i, message) {
                                        $errors.append('<span style="color:red">' + esc(message) + '</span><br>');
                                    });
                                });
                            } else {
                                $errors.html('<span style="color:red">An unexpected error occurred. Please try again.</span>');
                            }
                        }
                    });
                });
            });

            function setDeactivateID(id) {
                $('#deactivate_user').val(id);
            }

            function setActivateID(id) {
                $('#activate_user').val(id);
            }

            function setUserCredID(id, username) {
                $('#user_cred_id').val(id);
                $('#update_user_username').val(username);
            }

            function getUserDetails(id) {
                $.ajax({
                    type: "GET",
                    url: "/user/details",
                    data: { id: id },
                    success: function (result) {
                        var user = (result && result['user']) || {};
                        var role = (result && result['user_role']) || {};

                        $('#update_user_id').val(user['id']);
                        $('#show_update_user_id').val(user['id']);
                        $('#update_date').val(user['date']);
                        $('#update_emp_name').val(user['name']);
                        $('#update_phone_no').val(user['phone_no']);
                        $('#update_email_add').val(user['email']);
                        $('#update_cnic_no').val(user['cnic_no']);
                        $('#update_add').val(user['address']);
                        $('#update_role').val(role['role_id'] != null ? role['role_id'] : '');
                    },
                    error: function () {
                        alert("Error while loading user details");
                    }
                });
            }

            function attachmentRow(label, path, id) {
                return '<tr>' +
                    '<td>' + esc(label) + '</td>' +
                    '<td>' + esc(path) + '</td>' +
                    "<td class='text-center'><a class='mb-1 mt-1 me-1 text-danger' href='/user/att/download/" + encodeURIComponent(id) + "'><i class='fas fa-download'></i></a></td>" +
                    "<td class='text-center'><a class='mb-1 mt-1 me-1 text-primary' href='/user/att/view/" + encodeURIComponent(id) + "' target='_blank'><i class='fas fa-eye text-primary'></i></a></td>" +
                    '</tr>';
            }

            function getAttachments(id) {
                var $body = $('#acc_attachements');
                $body.empty();

                $.ajax({
                    type: "GET",
                    url: "/user/attachements",
                    data: { id: id },
                    success: function (result) {
                        $body.empty(); // clear again so quick successive clicks never mix results

                        var rows = '';
                        $.each(result || [], function (k, v) {
                            if (v['picture'] != null) {
                                rows += attachmentRow('Profile Picture', v['picture'], id);
                            }
                            if (v['cnic_front'] != null) {
                                rows += attachmentRow('CNIC Front', v['cnic_front'], id);
                            }
                            if (v['cnic_back'] != null) {
                                rows += attachmentRow('CNIC Back', v['cnic_back'], id);
                            }
                        });

                        $body.html(rows || '<tr><td colspan="4" class="text-center">No attachments</td></tr>');
                    },
                    error: function () {
                        alert("Error while loading attachments");
                    }
                });
            }

            function deleteDevice(deviceID) {
                if (!confirm('Are you sure you want to delete this device?')) {
                    return;
                }

                fetch('/user/del-devices/' + encodeURIComponent(deviceID), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken(),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    }
                })
                .then(function (response) {
                    if (response.ok) {
                        getRegDevices(); // refresh the list, keep the window open
                        return;
                    }
                    return response.json().catch(function () { return {}; }).then(function (data) {
                        throw new Error(data.message || 'An error occurred.');
                    });
                })
                .catch(function (error) {
                    alert(error.message);
                });
            }

            function getRegDevices() {
                var $body = $('#regDevices');
                $body.html('<tr><td colspan="6" class="text-center">Loading...</td></tr>');

                $.ajax({
                    type: "GET",
                    url: "/user/reg-devices",
                    success: function (result) {
                        var rows = '';
                        $.each(result || [], function (k, v) {
                            rows += '<tr>' +
                                '<td>' + (k + 1) + '</td>' +
                                '<td>' + esc(v['user']) + '</td>' +
                                '<td>' + esc(v['system_name']) + '</td>' +
                                '<td>' + esc(v['browser']) + '</td>' +
                                '<td>' + esc(v['date']) + '</td>' +
                                "<td class='text-center'><a class='mb-1 mt-1 me-1 text-danger' href='#' onclick='deleteDevice(" + Number(v['id']) + "); return false;'><i class='fas fa-trash'></i></a></td>" +
                                '</tr>';
                        });
                        $body.html(rows || '<tr><td colspan="6" class="text-center">No registered devices</td></tr>');
                    },
                    error: function () {
                        $body.html('<tr><td colspan="6" class="text-center text-danger">Error while loading devices</td></tr>');
                    }
                });
            }
        </script>
	</body>
</html>