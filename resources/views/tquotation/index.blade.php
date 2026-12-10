@include('../layouts.header')
	<body>
		<section class="body">
            @include('layouts.homepageheader')
			<div class="inner-wrapper cust-pad">
				@include('layouts.leftmenu')
				<section role="main" class="content-body">
                    <div class="row">
                        <div class="col">
                            <section class="card">
                                <header class="card-header" style="display: flex;justify-content: space-between;">
                                    <h2 class="card-title">All Quotations Pipes/Girders</h2>
                                    <form class="text-end" action="{{ route('new-tquotation') }}" method="GET">
                                        <button type="submit" class="btn btn-primary mt-2"> <i class="fas fa-plus"></i> New Quotation</button>
                                    </form>
                                </header>
                                <div class="card-body">
                                    <div>
                                        <div class="col-md-5" style="display:flex;">
                                            <select class="form-control" style="margin-right:10px" id="columnSelect">
                                                <option selected disabled>Search by</option>
                                                <option value="1">by Code</option>
                                                <option value="2">by Date</option>
                                                <option value="3">by Customer Name</option>
                                                <option value="4">by PO#</option>
                                                <option value="5">by Dispatch From</option>
                                                <option value="6">by Person Name</option>
                                                <option value="7">by Remarks</option>
                                                <option value="8">by SaleInv #</option>
                                                <option value="9">by Weight (kg)</option>
                                                <option value="10">by Bill Amount</option>
                                                <option value="11">by Conveyance Charges</option>
                                                <option value="12">by Labour Charges</option>
                                                <option value="13">by Discount</option>
                                                <option value="14">by Net Amount</option>
                                            </select>
                                            <input type="text" class="form-control" id="columnSearch" placeholder="Search By Column"/>
                                        </div>
                                    </div>
                                    <div class="modal-wrapper table-scroll">
                                        <table class="table table-bordered table-striped mb-0" id="cust-datatable-default">
                                            <thead>
                                                <tr>
                                                    <th style="display:none">Quot #</th>
                                                    <th>Code</th>
                                                    <th>Date</th>
                                                    <th>Customer Name</th>
                                                    <th>PO #</th>
                                                    <th>Dispatch From</th>
                                                    <th>Person Name</th>
                                                    <th>Remarks</th>
                                                    <th>SaleInv #</th>
                                                    <th>Weight (kg)</th>
                                                    <th>Bill Amount</th>
                                                    <th>Conveyance Charges</th>
                                                    <th>Labour Charges</th>
                                                    <th>Discount</th>
                                                    <th>Net Amount</th>
                                                    <th>Status</th>
                                                    <th>Att.</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($quot2 as $key => $row)
                                                @php
                                                    $net_amount = (float) $row->total_bill + (float) $row->ConvanceCharges + (float) $row->LaborCharges - (float) $row->Bill_discount;
                                                @endphp
                                                <tr>
                                                    <td style="display:none">{{$row->Sale_inv_no}}</td>
                                                    <td>{{$row->prefix}}{{$row->Sale_inv_no}}</td>
                                                    <td>{{ \Carbon\Carbon::parse($row->sa_date)->format('d-m-y') }}</td>
                                                    <td>{{$row->acc_name}}</td>
                                                    <td>{{$row->pur_ord_no}}</td>
                                                    <td>{{$row->disp_to}}</td>
                                                    <td>{{$row->Cash_pur_name}}</td>
                                                    <td class="limited-text">{{$row->Sales_Remarks}}</td>
                                                    <td>{{$row->sales_against}}</td>
                                                    <td>{{$row->weight_sum}}</td>
                                                    <td>{{$row->total_bill}}</td>
                                                    <td>{{$row->ConvanceCharges}}</td>
                                                    <td>{{$row->LaborCharges}}</td>
                                                    <td>{{$row->Bill_discount}}</td>
                                                    <td><strong style="font-size:15px">{{ number_format($net_amount, 0) }}</strong></td>

                                                    @if(filled($row->sales_against))
                                                        <td> <i class="fas fa-circle" style="color:green;font-size:10px"></i> Closed </td>
                                                    @else
                                                        <td> <i class="fas fa-circle" style="color:red;font-size:10px"></i> Not Closed </td>
                                                    @endif
                                                    <td><a class="mb-1 mt-1 me-1 modal-with-zoom-anim ws-normal" onclick="getAttachments({{$row->Sale_inv_no}})" href="#attModal">View</a></td>
                                                    <td class="actions">
                                                        <a href="{{ route('show-tquotation',$row->Sale_inv_no) }}" class=""><i class="fas fa-eye text-primary"></i></a>
                                                        <span class="separator"> | </span>
                                                        <a href="{{ route('edit-tquotation',$row->Sale_inv_no) }}" class=""><i class="fas fa-pencil-alt text-success"></i></a>
                                                        @if(session('user_role')==1)
                                                        <span class="separator"> | </span>
                                                        <a class="mb-1 mt-1 me-1 modal-with-zoom-anim ws-normal" onclick="setId({{$row->Sale_inv_no}})" href="#deleteModal"><i class="far fa-trash-alt text-danger" style="color:red"></i></a>
                                                        @endif
                                                    </td>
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

        <div id="deleteModal" class="zoom-anim-dialog modal-block modal-block-danger mfp-hide">
            <form method="post" action="{{ route('delete-tquotation') }}">
                @csrf
                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Delete Quotation</h2>
                    </header>
                    <div class="card-body">
                        <div class="modal-wrapper">
                            <div class="modal-icon">
                                <i class="fas fa-question-circle"></i>
                            </div>
                            <div class="modal-text">
                                <p class="mb-0">Are you sure that you want to delete this Quotation?</p>
                                <input name="delete_quot2" id="deleteID" hidden>
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-danger">Delete</button>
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

                        <table class="table table-bordered table-striped mb-0" id="datatable-default">
                            <thead>
                                <tr>
                                    <th>Attachment Path</th>
                                    <th>Download</th>
                                    <th>View</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody id="quotation_attachements">

                            </tbody>
                        </table>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-default modal-dismiss">Cancel</button>
                        </div>
                    </div>
                </footer>
            </section>
        </div>

        @include('../layouts.footerlinks')

        <script>
            $(document).ready(function () {
                var table = $('#cust-datatable-default').DataTable();

                // Apply the search to the selected column, or to the whole table when no column is chosen
                function applyColumnSearch() {
                    var column = $('#columnSelect').val(); // null while the placeholder is selected
                    var term = $('#columnSearch').val();

                    table.search('').columns().search('');

                    if (column === null || column === '' || isNaN(column)) {
                        table.search(term);
                    } else {
                        table.column(parseInt(column, 10)).search(term);
                    }
                    table.draw();
                }

                $('#columnSelect').on('change', function () {
                    $('#columnSearch').val('');
                    table.search('').columns().search('').draw(); // reset all filters
                });

                $('#columnSearch').on('keyup change', applyColumnSearch);
            });

            function setId(id) {
                $('#deleteID').val(id);
            }

            function escapeHtml(s) {
                return String(s == null ? '' : s)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function getAttachments(id) {
                var $body = $('#quotation_attachements');
                $body.empty();

                $.ajax({
                    type: "GET",
                    url: "/tquotation/attachements",
                    data: { id: id },
                    success: function (result) {
                        $body.empty(); // clear again so quick successive clicks never mix results

                        if (!result || !result.length) {
                            $body.append('<tr><td colspan="4" class="text-center">No attachments</td></tr>');
                            return;
                        }

                        $.each(result, function (k, v) {
                            var attId = encodeURIComponent(v['att_id']);
                            var html = "<tr>";
                            html += "<td>" + escapeHtml(v['att_path']) + "</td>";
                            html += "<td class='text-center'><a class='mb-1 mt-1 mr-2 me-1 text-danger' href='/tquotation/download/" + attId + "'><i class='fas fa-download'></i></a></td>";
                            html += "<td class='text-center'><a class='mb-1 mt-1 me-1 text-primary' href='/tquotation/view/" + attId + "' target='_blank'><i class='fas fa-eye text-primary'></i></a></td>";
                            html += "<td class='text-center'><a class='mb-1 mt-1 me-1 text-primary' href='#' onclick='deleteFile(" + Number(v['att_id']) + ", this); return false;'><i class='fas fa-trash'></i></a></td>";
                            html += "</tr>";
                            $body.append(html);
                        });
                    },
                    error: function () {
                        alert("Error while loading attachments");
                    }
                });
            }

            function deleteFile(fileId, link) {
                if (!confirm('Are you sure you want to delete this file?')) {
                    return;
                }

                var meta = document.querySelector('meta[name="csrf-token"]');
                var token = meta ? meta.getAttribute('content') : '{{ csrf_token() }}';

                fetch('/tquotation/deleteAttachment/' + encodeURIComponent(fileId), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    }
                })
                .then(function (response) {
                    if (response.ok) {
                        // Remove the row and keep the modal open
                        $(link).closest('tr').remove();
                        if ($('#quotation_attachements tr').length === 0) {
                            $('#quotation_attachements').append('<tr><td colspan="4" class="text-center">No attachments</td></tr>');
                        }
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
        </script>
	</body>
</html>