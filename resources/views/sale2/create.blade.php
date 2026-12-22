@include('../layouts.header')
	<body>
		<section class="body">
			@include('../layouts.pageheader')
			<div class="inner-wrapper cust-pad">
				<section role="main" class="content-body" style="margin:0px">
					<form method="post" action="{{ route('store-sales2') }}" enctype="multipart/form-data" id="addForm">
						@csrf
						<div class="row">	
							<div class="col-md-6 col-sm-12  mb-3">								
								<section class="card">
									<header class="card-header" style="display: flex;justify-content: space-between;">
										<h2 class="card-title">Sale Pipe</h2>
										<div class="card-actions">
											<button type="button" class="btn btn-danger modal-with-zoom-anim ws-normal mb-2" onclick="getInvFromStockOut()" href="#getPur2FromStockOut" > From Stock Out </button>
											<button type="button" class="btn btn-danger modal-with-zoom-anim ws-normal mb-2" onclick="getFromPurchase2()" href="#getPurchase2" > From Purchase 2 </button>
										</div>
									</header>

									<div class="card-body">
										<div class="row form-group mb-2">
											<div class="col-6 mb-2">
												<label class="col-form-label" >Invoice No.</label>
												<input type="text" placeholder="(New Invoice)" class="form-control" disabled>
												<input type="hidden" id="itemCount" name="items" value="1" class="form-control">
												<input type="hidden" id="isInduced" name="isInduced" value="0" class="form-control" >
												<input type="hidden" id="inducedID" name="inducedID" class="form-control" >
												<input type="hidden" id="inducedPrefix" name="inducedPrefix" class="form-control" >
											</div>
											<div class="col-6 mb-2">
												<label class="col-form-label" >Date</label>
												<input type="date" name="sa_date" value="<?php echo date('Y-m-d'); ?>" id="stck_in_date" class="form-control">
											</div>
											<div class="col-6 mb-2">
												<label class="col-form-label" >Bill No.</label>
												<input type="text" placeholder="Bill No." name="pur_ord_no" id="stock_in_pur_inv" class="form-control">
											</div>
											<div class="col-6 mb-3">
												<label class="col-form-label">Attachements</label>
												<input type="file" class="form-control" name="att[]" multiple accept=".zip, application/zip, application/pdf, image/png, image/jpeg">
											</div>
											<div class="col-sm-12 col-md-12 mb-3">
												<label class="col-form-label">Account Name<span style="color: red;"><strong>*</strong></span></label>
												<select data-plugin-selecttwo class="form-control select2-js"  name="account_name" id="account_name" required>
													<option value="" disabled selected>Select Account</option>
													@foreach($coa as $key => $row)	
														<option value="{{$row->ac_code}}">{{$row->ac_name}}</option>
													@endforeach
												</select>
											</div>
									  </div>
									</div>
								</section>
							</div>

							<div class="col-md-6 col-sm-12 mb-3">								
								<section class="card">
									<header class="card-header">
										<h2 class="card-title">Company Details</h2>
									</header>

									<div class="card-body">
										<div class="row form-group mb-2">
											<div class="col-sm-12 col-md-6 mb-3">
												<label class="col-form-label">Company Name<span style="color: red;"><strong>*</strong></span></label>
												<select data-plugin-selecttwo class="form-control select2-js"  id="company_name" required disabled>
													<option value="" disabled selected>Select Account</option>
													@foreach($coa2 as $key => $row)	
														<option value="{{$row->ac_code}}">{{$row->ac_name}}</option>
													@endforeach
												</select>
												<input type="hidden" name="disp_account_name" id="disp_account_name" required class="form-control">
											</div>
											<div class="col-sm-3 col-md-6 mb-2">
												<label class="col-form-label" >Name of Person</label>
												<input type="text" placeholder="Name of Person" name="Cash_pur_name" id="Cash_pur_name" class="form-control">
											</div>
											<div class="col-sm-12 col-md-6 mb-2">
												<label class="col-form-label" >Pur Inv. No.</label>
												<input type="text" placeholder="Sale Inv. No." id="show_sal_inv_no" disabled class="form-control">
												<input type="hidden" placeholder="Sale Inv. No." name="sal_inv_no" id="sal_inv_no" class="form-control">
											</div>

											<div class="col-sm-3 col-md-6 mb-2">
												<label class="col-form-label" >Person Address</label>
												<input type="text" placeholder="Person Address" name="cash_Pur_address" id="cash_pur_address" class="form-control">
											</div>

											<div class="col-12 mb-12">
												<label class="col-form-label">Remarks</label>
												<textarea rows="2" cols="50" name="Sales_Remarks" id="Sales_Remarks" placeholder="Remarks" class="form-control cust-textarea"></textarea>
											</div>	

									  </div>
									</div>
								</section>
							</div>

							<div class="col-12 mb-3">
								<section class="card">
									<header class="card-header" style="display: flex;justify-content: space-between;">
										<h2 class="card-title">Sale Pipe Details</h2>
										<div class="card-actions">
											<button type="button" class="btn btn-primary" onclick="addNewRow_btn()"> <i class="fas fa-plus"></i> Add New Row </button>
										</div>
									</header>
									<div class="card-body" style="overflow-x:auto;max-height:450px;overflow-y:auto">
										<table class="table table-bordered table-striped mb-0" id="myTable" >
											<thead>
												<tr>
													<th width="7%">Code<span style="color: red;"><strong>*</strong></span></th>
													<th width="20%">Item Name<span style="color: red;"><strong>*</strong></span></th>
													<th width="20%">Remarks</th>
													<th width="7%">Qty<span style="color: red;"><strong>*</strong></span></th>
													<th width="7.5%">Price/Unit<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">Len<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">%<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">Weight</th>
													<th width="7%">Amount</th>
													<th width="7%">Price Date</th>
													<th width=""></th>
												</tr>
											</thead>
											<tbody id="Purchase2Table">
											</tbody>
										</table>
									</div>

									<footer class="card-footer" >
										<div class="row">
											<div class="row form-group mb-3">
												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Total Amount</label>
													<input type="text" id="totalAmount" name="totalAmount" placeholder="Total Amount" class="form-control" disabled>
												</div>

												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Total Weight</label>
													<input type="text" id="total_weight" placeholder="Total Weight" class="form-control" disabled>
												</div>

												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Total Quantity</label>
													<input type="text" id="total_quantity" placeholder="Total Quantity" class="form-control" disabled>
												</div>


												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Conveyance Charges</label>
													<input type="number" step="any" id="convance_charges" onchange="netTotal()" name="ConvanceCharges" placeholder="Conveyance Charges" class="form-control">
												</div>

												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Labour Charges</label>
													<input type="number" step="any" id="labour_charges"  onchange="netTotal()" name="LaborCharges" placeholder="Labour Charges" class="form-control">
												</div>

												<div class="col-12 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Bill Discount </label>
													<div class="row">
														<div class="col-8">
															<input type="number" step="any" id="bill_discount" onchange="netTotal()" name="Bill_discount" placeholder="Bill Discount" class="form-control">
														</div>
														<div class="col-4">
															<input type="text"  id="bill_perc" class="form-control" placeholder="0%" disabled>
														</div>
													</div>
												</div>

												<div class="col-12 col-md-12 pb-sm-3 pb-md-0 text-end">
													<h3 class="font-weight-bold mt-3 mb-0 text-5 text-primary">Net Amount</h3>
													<span class="">
														<strong class="text-4 text-primary">PKR <span id="netTotal" class="text-4 text-danger">0.00 </span></strong>
													</span>
												</div>
											</div>
										</div>
									</footer>
									<footer class="card-footer">
										<div class="row form-group mb-2">
											<div class="text-end">
												<button type="button" class="btn btn-danger mt-2"  onclick="window.location='{{ route('all-sale2invoices-paginate') }}'"> <i class="fas fa-trash"></i> Discard Invoice</button>
												<button type="submit" class="btn btn-primary mt-2" id="submitBtn"> <i class="fas fa-save"></i> Add Invoice</button>
											</div>
										</div>
									</footer>
								</section>
							</div>
						</div>
					</form>
				</section>
			</div>
		</section>

		<div id="getPurchase2" class="zoom-anim-dialog modal-block modal-block-danger mfp-hide">
			<section class="card">
				<header class="card-header">
					<h2 class="card-title">Induced From Purchase Pipe</h2>
				</header>
				<div class="card-body">
					<div class="modal-wrapper" style="overflow-x:auto">
						<table class="table table-bordered table-striped mb-0" >
							<thead>
								<tr>
									<th>ID</th>
									<th>Company Name</th>
									<th>Date</th>
									<th>Mill Inv #</th>
									<th>Customer Name</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody id="unclosed_purchases_list">

							</tbody>
						</table>
					</div>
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

		<div id="getPur2FromStockOut" class="zoom-anim-dialog modal-block modal-block-danger mfp-hide">
			<section class="card">
				<header class="card-header">
					<h2 class="card-title">Induced From Godown</h2>
				</header>
				<div class="card-body">
					<div class="modal-wrapper" style="overflow-x:auto">
						<table class="table table-bordered table-striped mb-0" >
							<thead>
								<tr>
									<th>ID</th>
									<th>Customer Name</th>
									<th>Date</th>
									<th>Gate Pass #</th>
									<th>Person Name</th>
									{{-- <th>Item Type</th> --}}
									<th>Action</th>
								</tr>
							</thead>
							<tbody id="unclosed_purchases_list_from_stock_out">

							</tbody>
						</table>
					</div>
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

<template id="itemOptions">
	<option value="" disabled selected>Select Item</option>
	@foreach($items as $key => $row)
		<option value="{{$row->it_cod}}">{{$row->item_name}}</option>
	@endforeach
</template>
<script>
	var index = 1;

	$(document).ready(function() {
		$(window).keydown(function(event){
			// Textarea mein Enter (nayi line) chalne do
			if (event.keyCode === 13 && event.target.tagName !== 'TEXTAREA') {
				event.preventDefault();
				return false;
			}
		});

		addRow(); // pehli khali row

		// Validation se pehle khali rows hata do (auto-add wali row submit rokti thi)
		$('#submitBtn').on('click', function() {
			$('#Purchase2Table tr').each(function() {
				var blank = !$(this).find('input[name="item_cod[]"]').val() && !$(this).find('select[name="item_name[]"]').val();
				if (blank && $('#Purchase2Table tr').length > 1) $(this).remove();
			});
			tableTotal();
		});

		$('#addForm').on('submit', function() {
			$('#submitBtn').prop('disabled', true); // double submit na ho
		});
	});

	// Tamam rows (manual, Purchase 2, Stock Out) isi function se banti hain
	function addRow(data, showRefresh) {
		data = data || {};
		var i = index++;

		var row = $('<tr>' +
			'<td><input type="text" class="form-control" name="item_cod[]" id="item_cod'+i+'" onchange="getItemDetails('+i+',1)" required></td>' +
			'<td><select data-plugin-selecttwo class="form-control select2-js" name="item_name[]" id="item_name'+i+'" onchange="getItemDetails('+i+',2)" required>' + $('#itemOptions').html() + '</select></td>' +
			'<td><input type="text" class="form-control" name="remarks[]" id="remarks'+i+'"></td>' +
			'<td><input type="number" class="form-control" name="pur2_qty2[]" id="pur2_qty2_'+i+'" onchange="rowTotal('+i+')" step="any" required></td>' +
			'<td><input type="number" class="form-control" name="pur2_per_unit[]" id="pur2_per_unit'+i+'" onchange="rowTotal('+i+')" step="any" required></td>' +
			'<td><input type="number" class="form-control" name="pur2_len[]" id="pur2_len'+i+'" onchange="rowTotal('+i+')" step="any" required></td>' +
			'<td><input type="number" class="form-control" name="pur2_percentage[]" id="pur2_percentage'+i+'" onchange="rowTotal('+i+')" step="any" required>' +
				'<input type="hidden" name="weight_per_piece[]" id="weight_per_piece'+i+'" onchange="rowTotal('+i+')"></td>' +
			'<td><input type="number" class="form-control" id="pur2_qty'+i+'" disabled>' +
				'<input type="hidden" name="pur2_qty[]" id="pur2_qty_show'+i+'"></td>' +
			'<td><input type="number" class="form-control" id="amount'+i+'" disabled></td>' +
			'<td><input type="date" class="form-control" id="pur2_price_date'+i+'" disabled>' +
				'<input type="hidden" name="pur2_price_date[]" id="pur2_price_date_show'+i+'"></td>' +
			'<td style="vertical-align: middle;"><button type="button" onclick="removeRow(this)" class="btn btn-danger" tabindex="1"><i class="fas fa-times"></i></button>' +
				(showRefresh ? ' <button type="button" onclick="enablePrice('+i+')" class="btn btn-warning"><i class="bx bx-refresh" style="font-size:20px"></i></button>' : '') +
			'</td></tr>');

		$('#Purchase2Table').append(row);

		// .val() se set karne par quotes aur null values HTML nahi torte
		$('#item_cod'+i).val(data.item_cod || '');
		$('#item_name'+i).val(data.item_cod || '');
		$('#remarks'+i).val(data.remarks || '');
		$('#pur2_qty2_'+i).val(data.qty || 0);
		$('#pur2_per_unit'+i).val(data.price || 0);
		$('#pur2_len'+i).val(data.length || 20);
		$('#pur2_percentage'+i).val(data.discount || 0);
		$('#weight_per_piece'+i).val(data.weight || 0);
		$('#pur2_price_date'+i+', #pur2_price_date_show'+i).val(data.date || '');

		$('#item_name'+i).select2();
		rowTotal(i);
		return i;
	}

	function removeRow(button) {
		if (!confirm("Are you sure you want to remove this row?")) return;
		if ($('#Purchase2Table tr').length > 1) {
			$(button).closest('tr').remove();
		}
		tableTotal();
	}

	function addNewRow() {
		var last = $('#Purchase2Table tr:last');
		if (!last.length || last.find('select').val()) {
			addRow();
		}
	}

	function addNewRow_btn() {
		addNewRow();
		$('#Purchase2Table tr:last input[name="item_cod[]"]').focus();
	}

	function getItemDetails(row_no, option) {
		var itemId = $((option == 1 ? '#item_cod' : '#item_name') + row_no).val();
		if (!itemId) return;

		$.ajax({
			type: "GET",
			url: "/item2/detail",
			data: {id: itemId},
			success: function(result) {
				if (!result || !result.length) {
					alert("Item not found");
					$('#item_cod'+row_no).val('').focus();
					$('#item_name'+row_no).val('').select2();
					$('#remarks'+row_no+', #pur2_price_date'+row_no+', #pur2_price_date_show'+row_no).val('');
					$('#pur2_per_unit'+row_no+', #weight_per_piece'+row_no).val(0);
					rowTotal(row_no);
					return;
				}
				$('#item_cod'+row_no).val(result[0]['it_cod']);
				$('#item_name'+row_no).val(result[0]['it_cod']).select2();
				$('#remarks'+row_no).val(result[0]['item_remark']);
				$('#pur2_per_unit'+row_no).val(result[0]['sales_price']);
				$('#pur2_price_date'+row_no+', #pur2_price_date_show'+row_no).val(result[0]['sale_rate_date']);
				$('#weight_per_piece'+row_no).val(result[0]['weight']);
				rowTotal(row_no);

				// Nayi row sirf tab jab aakhri row bhari ho
				if ($('#item_cod'+row_no).closest('tr').is(':last-child')) {
					addNewRow();
				}
			},
			error: function() {
				alert("error");
			}
		});
	}

	function rowTotal(i) {
		var qty = parseFloat($('#pur2_qty2_'+i).val()) || 0;
		var price = parseFloat($('#pur2_per_unit'+i).val()) || 0;
		var percent = parseFloat($('#pur2_percentage'+i).val()) || 0;
		var length = parseFloat($('#pur2_len'+i).val()) || 0;
		var weightPc = parseFloat($('#weight_per_piece'+i).val()) || 0;

		var amount = ((qty * price) + ((qty * price) * (percent / 100))) * length;
		var weight = Number((qty * weightPc).toFixed(3));

		$('#amount'+i).val(amount.toFixed(2));
		$('#pur2_qty'+i+', #pur2_qty_show'+i).val(weight);

		tableTotal();
	}

	function tableTotal() {
		var totalAmount = 0, totalWeight = 0, totalQuantity = 0;

		$('#Purchase2Table tr').each(function() {
			totalAmount += Number($(this.cells[8]).find('input').val());
			totalWeight += Number($(this.cells[7]).find('input').val());
			totalQuantity += Number($(this.cells[3]).find('input').val());
		});

		$('#totalAmount').val(totalAmount.toFixed());
		$('#total_weight').val(Number(totalWeight.toFixed(3)));
		$('#total_quantity').val(totalQuantity);
		$('#itemCount').val($('#Purchase2Table tr').length);
		netTotal();
	}

	function netTotal() {
		var total = Number($('#totalAmount').val());
		var conveyance = Number($('#convance_charges').val());
		var labour = Number($('#labour_charges').val());
		var discount = Number($('#bill_discount').val());

		var net = (total + conveyance + labour - discount).toFixed(0);
		$('#netTotal').text(net.replace(/\B(?=(\d{3})+(?!\d))/g, ","));
		$('#bill_perc').val((total ? Number(((discount / total) * 100).toFixed(2)) : 0) + ' %');
	}

	// null ko khali aur HTML ko escape karo
	function esc(value) {
		return $('<div>').text(value == null ? '' : value).html();
	}

	function loadUnclosed(url, tbody, buildCells) {
		$(tbody).empty();
		$.ajax({
			type: "GET",
			url: url,
			success: function(result) {
				$(tbody).empty(); // double click par duplicate rows na banein
				$.each(result, function(k, v) {
					$(tbody).append('<tr>' + buildCells(v) + '</tr>');
				});
			},
			error: function() {
				alert("error");
			}
		});
	}

	function pickButton(fn, id) {
		return "<td class='text-center'><a class='btn btn-danger mb-1 mt-1 me-1' href='#' onclick='"+fn+"("+Number(id)+"); return false;'><i class='fas fa-check text-light'></i></a></td>";
	}

	function getInvFromStockOut() {
		loadUnclosed("/tstock_out/getunclosed/", '#unclosed_purchases_list_from_stock_out', function(v) {
			return "<td>"+esc(v['prefix'])+esc(v['Sal_inv_no'])+"</td>" +
				"<td>"+esc(v['acc_name'])+"</td>" +
				"<td>"+moment(v['sa_date']).format('DD-MM-YY')+"</td>" +
				"<td>"+esc(v['mill_gate'])+"</td>" +
				"<td>"+esc(v['cash_pur_name'])+"</td>" +
				pickButton('inducedStockOutItems', v['Sal_inv_no']);
		});
	}

	function getFromPurchase2() {
		loadUnclosed("/purchase2/getunclosed/", '#unclosed_purchases_list', function(v) {
			return "<td>"+esc(v['prefix'])+esc(v['Sale_inv_no'])+"</td>" +
				"<td>"+esc(v['acc_name'])+"</td>" +
				"<td>"+moment(v['sa_date']).format('DD-MM-YY')+"</td>" +
				"<td>"+esc(v['pur_ord_no'])+"</td>" +
				"<td>"+esc(v['disp_acc'])+"</td>" +
				pickButton('inducedPurchase2Items', v['Sale_inv_no']);
		});
	}

	function fillHeader(h, invNo, accountId, companyId, type) {
		var ref = (h['prefix'] || '') + invNo;
		$('#stck_in_date').val(h['sa_date']);
		$('#account_name').val(accountId).trigger('change');
		$('#company_name').val(companyId).trigger('change');
		$('#disp_account_name').val(companyId);
		$('#sal_inv_no, #show_sal_inv_no').val(ref);
		$('#inducedID').val(invNo);
		$('#inducedPrefix').val(h['prefix']);
		$('#isInduced').val(type);
	}

	function loadInvoice(url, fill) {
		$.ajax({
			type: "GET",
			url: url,
			success: function(result) {
				// Data aane ke baad hi purani rows hatao
				$('#Purchase2Table').empty();
				index = 1;
				fill(result['pur1'], result['pur2']);
				if (!$('#Purchase2Table tr').length) addRow();
				tableTotal();
				$.magnificPopup.close();
			},
			error: function() {
				alert("error");
			}
		});
	}

	function inducedPurchase2Items(id) {
		loadInvoice("/purchase2/getItems/" + id, function(h, items) {
			fillHeader(h, h['Sale_inv_no'], h['Cash_pur_name_ac'], h['account_name'], 2);
			$('#Cash_pur_name').val(h['Cash_pur_name']);
			$('#cash_pur_address').val(h['cash_Pur_address']);

			$.each(items, function(k, v) {
				addRow({
					item_cod: v['item_cod'], remarks: v['remarks'], qty: v['Sales_qty2'],
					price: v['sales_price'], length: v['length'], discount: v['discount'],
					weight: v['weight_pc'], date: v['rat_dat']
				}, true);
			});
		});
	}

	function inducedStockOutItems(id) {
		loadInvoice("/tstock_out/getItems/" + id, function(h, items) {
			fillHeader(h, h['Sal_inv_no'], h['account_name'], 32, 1); // 32 = fixed company account
			$('#Cash_pur_name').val(h['cash_pur_name']);
			$('#cash_pur_address').val(h['cash_pur_address']);
			$('#Sales_Remarks').val(h['sales_remarks']);

			$.each(items, function(k, v) {
				addRow({
					item_cod: v['item_cod'], remarks: v['remarks'], qty: v['sales_qty'],
					price: v['sales_price'], weight: v['weight_pc'], date: v['sale_rate_date']
				});
			});
		});
	}

	function enablePrice(row_no) {
		var itemId = $('#item_cod' + row_no).val();
		if (!itemId) return;

		$.ajax({
			type: "GET",
			url: "/item2/detail",
			data: {id: itemId},
			success: function(result) {
				if (!result || !result.length) return alert("Item not found");
				$('#pur2_per_unit' + row_no).val(result[0]['sales_price']).addClass('text-danger fw-bold');
				$('#pur2_price_date'+row_no+', #pur2_price_date_show'+row_no).val(result[0]['sale_rate_date']);
				rowTotal(row_no); // naya rate aane par amount bhi update ho
			},
			error: function() {
				alert("error");
			}
		});
	}
</script>
	</body>
</html>