@include('../layouts.header')
	<body>
		<section class="body">
		@include('../layouts.pageheader')
		<div class="inner-wrapper cust-pad">
				<section role="main" class="content-body" style="margin:0px">
					<form method="post" action="{{ route('update-tquotation') }}" enctype="multipart/form-data" onkeydown="return event.target.tagName === 'TEXTAREA' || event.key != 'Enter';" id="addForm">
						@csrf
						<div class="row">
							<div class="col-12 mb-3">
								<section class="card">
									<header class="card-header" style="display: flex;justify-content: space-between;">
										<h2 class="card-title">Edit Quotation Pipes/Girders</h2>
										<div class="card-actions">
											<button type="button" class="btn btn-primary" onclick="addNewRow_btn()"> <i class="fas fa-plus"></i> Add New Row </button>
										</div>
									</header>


									<div class="card-body">
										<div class="row form-group mb-2">
											<div class="col-6 col-md-2 mb-2">
												<label class="col-form-label" >Quotation No.</label>
												<input type="text" placeholder="(Edit Quotation)" class="form-control" value="{{$pur2->prefix}}{{$pur2->Sale_inv_no}}" disabled>
												<input type="hidden" placeholder="Invoice #" class="form-control" value="{{$pur2->Sale_inv_no}}" name="pur2_id">
												<input type="hidden" id="itemCount" name="items" value="1" class="form-control">
											</div>
											<div class="col-6 col-md-2 mb-2">
												<label class="col-form-label" >Date</label>
												<input type="date" name="sa_date" value="{{$pur2->sa_date}}" autofocus class="form-control">
											</div>

											<div class="col-sm-12 col-md-4 mb-3">
												<label class="col-form-label">Customer Name<span style="color: red;"><strong>*</strong></span></label>
												<select data-plugin-selecttwo class="form-control select2-js"  name="account_name" required>
													<option value="" disabled selected>Select Customer Name</option>
													@foreach($coa as $key => $row)
														<option value="{{$row->ac_code}}" {{ $pur2->account_name == $row->ac_code ? 'selected' : '' }}>{{$row->ac_name}}</option>
													@endforeach
												</select>
											</div>
											<div class="col-6 col-md-2 mb-2">
												<label class="col-form-label" >PO#</label>
												<input type="text" placeholder="PO#" name="pur_ord_no" value="{{$pur2->pur_ord_no}}" class="form-control">
											</div>
											<div class="col-6 col-md-2 mb-2">
												<label class="col-form-label">Sale Inv#</label>
												<label class="col-form-label" style="cursor: pointer; color: blue; text-decoration: underline; float: right;" id="edit-sale-inv">Enable</label>
												<input type="text" placeholder="Sale Inv. No." name="sales_against" value="{{$pur2->sales_against}}" id="sale-inv-no" disabled class="form-control">
													<!-- Hidden Input Field (posted while the visible field is disabled) -->
													<input type="hidden" placeholder="Sale Inv. No." class="form-control" value="{{$pur2->sales_against}}" name="hidden_sales_against" id="hidden-sale-inv-no">

											</div>

											<div class="col-sm-12 col-md-4 mb-3">
												<label class="col-form-label">Dispatch From<span style="color: red;">*</span></label>
												<select data-plugin-selecttwo class="form-control select2-js"  name="disp_account_name" required>
													<option value="" disabled selected>Select Dispatch From</option>
													@foreach($coa as $key => $row)
														<option value="{{$row->ac_code}}" {{ $pur2->Cash_pur_name_ac == $row->ac_code ? 'selected' : '' }}>{{$row->ac_name}}</option>
													@endforeach
												</select>
											</div>
											<div class="col-sm-3 col-md-2 mb-2">
												<label class="col-form-label" >Name of Person</label>
												<input type="text" placeholder="Name of Person" name="Cash_pur_name" value="{{$pur2->Cash_pur_name}}" class="form-control">
											</div>


											<div class="col-sm-3 col-md-2 mb-2">
												<label class="col-form-label" >Person Address</label>
												<input type="text" placeholder="Person Address" name="cash_Pur_address" value="{{$pur2->cash_Pur_address}}" class="form-control">
											</div>

											<div class="col-sm-12 col-md-4 mb-3">
												<label class="col-form-label">Attachments</label>
												<input type="file" class="form-control" name="att[]" multiple accept=".zip, application/zip, application/pdf, image/png, image/jpeg">
											</div>

											<div class="col-6 mb-2">
												<label class="col-form-label">Remarks</label>
												<textarea rows="4" cols="50" name="Sales_Remarks" id="Sales_Remarks"  placeholder="Remarks" class="form-control cust-textarea">{{$pur2->Sales_Remarks}}</textarea>
											</div>

											<div class="col-6 mb-2">
												<label class="col-form-label">Terms And Conditions</label>
												<textarea rows="4" cols="50" name="tc" id="tc" placeholder="Terms And Conditions" class="form-control cust-textarea">{{$pur2->tc}}</textarea>
											</div>

									  </div>
									</div>

									<div class="card-body" style="overflow-x:auto;min-height:450px;max-height:450px;overflow-y:auto">
										<table class="table table-bordered table-striped mb-0" id="myTable" >
											<thead>
												<tr>
													<th width="7%">Code<span style="color: red;"><strong>*</strong></span></th>
													<th width="20%">Item Name<span style="color: red;"><strong>*</strong></span></th>
													<th width="20%">Remarks</th>
													<th width="7%">Quantity<span style="color: red;"><strong>*</strong></span></th>
													<th width="7.5%">Price/Unit<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">Length<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">Percent<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">Weight</th>
													<th width="7%">Amount</th>
													<th width="7%">Price Date</th>
													<th width=""></th>
												</tr>
											</thead>
											<tbody id="Quotation2Table">
												@foreach ($pur2_item as $pur2_key => $pur2_items)
													<tr>
														<td>
															<input type="text" class="form-control" name="item_cod[]" id="item_cod{{$pur2_key+1}}" value="{{$pur2_items->item_cod}}" onchange="getItemDetails({{$pur2_key+1}},1)" required>
														</td>
														<td>
															<select data-plugin-selecttwo class="form-control select2-js" id="item_name{{$pur2_key+1}}" name="item_name[]" onchange="getItemDetails({{$pur2_key+1}},2)" required>
																<option value="" selected disabled>Select Item</option>
																@foreach($items as $key => $row)
																	<option value="{{$row->it_cod}}" {{ $pur2_items->item_cod == $row->it_cod ? 'selected' : '' }}>{{$row->item_name}}</option>
																@endforeach
															</select>
														</td>
														<td>
															<input type="text" class="form-control" id="remarks{{$pur2_key+1}}" value="{{$pur2_items->remarks}}" name="remarks[]">
														</td>
														<td>
															<input type="number" class="form-control" name="pur2_qty2[]" id="pur2_qty2_{{$pur2_key+1}}" onchange="CalculateRowWeight({{$pur2_key+1}})" value="{{$pur2_items->Sales_qty2}}" step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" name="pur2_per_unit[]" onchange="rowTotal({{$pur2_key+1}})" id="pur2_per_unit{{$pur2_key+1}}" value="{{$pur2_items->sales_price}}" step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" name="pur2_len[]" id="pur2_len{{$pur2_key+1}}" onchange="rowTotal({{$pur2_key+1}})" value="{{$pur2_items->length}}" step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" name="pur2_percentage[]" id="pur2_percentage{{$pur2_key+1}}" onchange="rowTotal({{$pur2_key+1}})" value="{{$pur2_items->discount}}" step="any" required>
															<input type="hidden" class="form-control" name="weight_per_piece[]" id="weight_per_piece{{$pur2_key+1}}" value="{{$pur2_items->weight_pc}}" step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" id="pur2_qty{{$pur2_key+1}}" step="any" value="{{$pur2_items->weight_pc * $pur2_items->Sales_qty2}}" required disabled>
															<input type="hidden" class="form-control" name="pur2_qty[]" id="pur2_qty_show{{$pur2_key+1}}" value="{{$pur2_items->weight_pc * $pur2_items->Sales_qty2}}"  step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" id="amount{{$pur2_key+1}}" value="{{(($pur2_items->Sales_qty2 * $pur2_items->sales_price)+(($pur2_items->Sales_qty2 * $pur2_items->sales_price) * ($pur2_items->discount/100))) * $pur2_items->length}}" required step="any" disabled>
														</td>
														<td>
															<input type="date" class="form-control" disabled id="pur2_price_date{{$pur2_key+1}}" value="{{$pur2_items->rat_dat}}">
															<input type="hidden" class="form-control" name="pur2_price_date[]" id="pur2_price_date_show{{$pur2_key+1}}" value="{{$pur2_items->rat_dat}}">
														</td>

														<td style="vertical-align: middle;">
															<button type="button" onclick="removeRow(this)" class="btn btn-danger" tabindex="-1"><i class="fas fa-times"></i></button>
														</td>
													</tr>
												@endforeach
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
													<input type="text" id="convance_charges" onchange="netTotal()" value="{{$pur2->ConvanceCharges}}"  name="ConvanceCharges"  placeholder="Conveyance Charges" class="form-control">
												</div>

												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Labour Charges</label>
													<input type="text" id="labour_charges"  onchange="netTotal()" value="{{$pur2->LaborCharges}}"  name="LaborCharges" placeholder="Labour Charges" class="form-control">
												</div>

												<div class="col-12 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Bill Discount </label>
													<div class="row">
														<div class="col-8">
															<input type="number" id="bill_discount" onchange="netTotal()" value="{{$pur2->Bill_discount}}"  name="Bill_discount" placeholder="Bill Discount" class="form-control">
														</div>
														<div class="col-4">
															<input type="text" id="bill_perc" class="form-control" placeholder="0%" disabled>
														</div>
													</div>
												</div>

												<div class="col-12 pb-sm-3 pb-md-0 text-end">
													<h3 class="font-weight-bold mt-3 mb-0 text-5 text-primary">Net Amount</h3>
													<span>
														<strong class="text-4 text-primary">PKR <span id="netTotal" class="text-4 text-danger">0.00 </span></strong>
													</span>
													<!-- Submitted copy of the net amount (the visible total fields are disabled and are not posted) -->
													<input type="hidden" id="net_amount" name="net_amount" value="0">
												</div>
											</div>
										</div>
									</footer>
									<footer class="card-footer">
										<div class="row form-group mb-2">
											<div class="text-end">
												<button type="button" class="btn btn-danger mt-2"  onclick="window.location='{{ route('all-tquotation') }}'"> <i class="fas fa-trash"></i> Discard Changes</button>
												<button type="submit" class="btn btn-primary mt-2" id="submitBtn"> <i class="fas fa-save"></i> Update Quotation</button>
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

		@include('../layouts.footerlinks')

		<script>
			// Item list passed from the server once (safe against quotes in item names).
			var ITEMS = @json(collect($items)->map(function ($r) { return ['code' => $r->it_cod, 'name' => $r->item_name]; })->values());

			// Next unique row id. Only ever increases, so ids never collide after a row is removed.
			var index = 2;

			function num(v) {
				var n = parseFloat(v);
				return isNaN(n) ? 0 : n;
			}

			function escapeHtml(s) {
				return String(s == null ? '' : s)
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;')
					.replace(/"/g, '&quot;')
					.replace(/'/g, '&#39;');
			}

			function itemOptionsHtml() {
				var html = '<option value="" disabled selected>Select Item</option>';
				for (var i = 0; i < ITEMS.length; i++) {
					html += '<option value="' + escapeHtml(ITEMS[i].code) + '">' + escapeHtml(ITEMS[i].name) + '</option>';
				}
				return html;
			}

			function recountItems() {
				$('#itemCount').val($('#Quotation2Table tr').length);
			}

			// Remove blank rows (no item chosen) before validating/submitting,
			// as long as at least one row remains.
			function removeEmptyRows() {
				$('#Quotation2Table tr').each(function () {
					var $tr = $(this);
					if ($('#Quotation2Table tr').length > 1 && !$tr.find('select[name="item_name[]"]').val()) {
						$tr.remove();
					}
				});
				recountItems();
				tableTotal();
			}

			$(document).ready(function () {
				// Next free id = existing row count + 1 (rows are rendered with ids 1..n)
				index = $('#Quotation2Table tr').length + 1;
				recountItems();
				tableTotal(); // fills totals and net amount from the loaded rows
			});

			$('#addForm').on('submit', function (e) {
				e.preventDefault(); // Prevent default submission initially

				var form = this;

				removeEmptyRows();

				if (!form.checkValidity()) {
					// Let browser show HTML5 validation messages
					form.reportValidity();
					return;
				}

				$('#submitBtn').prop('disabled', true); // prevent double submit
				form.submit();
			});

			function removeRow(button) {
				if ($('#Quotation2Table tr').length > 1) {
					$(button).closest('tr').remove();
					recountItems();
				}
				tableTotal();
			}

			function addNewRow() {
				var $lastRow = $('#Quotation2Table tr:last');
				var latestValue = $lastRow.find('select[name="item_name[]"]').val();
				if (!latestValue) {
					return; // last row is still empty, don't stack blank rows
				}

				var i = index;
				var tbody = document.getElementById('Quotation2Table');
				var newRow = tbody.insertRow(tbody.rows.length);

				newRow.innerHTML =
					'<td><input type="text" class="form-control" name="item_cod[]" id="item_cod' + i + '" onchange="getItemDetails(' + i + ',1)" required></td>' +
					'<td><select data-plugin-selecttwo class="form-control select2-js" id="item_name' + i + '" name="item_name[]" onchange="getItemDetails(' + i + ',2)" required>' + itemOptionsHtml() + '</select></td>' +
					'<td><input type="text" class="form-control" id="remarks' + i + '" name="remarks[]"></td>' +
					'<td><input type="number" class="form-control" name="pur2_qty2[]" id="pur2_qty2_' + i + '" onchange="CalculateRowWeight(' + i + ')" value="0" step="any" required></td>' +
					'<td><input type="number" class="form-control" name="pur2_per_unit[]" id="pur2_per_unit' + i + '" onchange="rowTotal(' + i + ')" value="0" step="any" required></td>' +
					'<td><input type="number" class="form-control" name="pur2_len[]" id="pur2_len' + i + '" onchange="rowTotal(' + i + ')" value="20" step="any" required></td>' +
					'<td>' +
						'<input type="number" class="form-control" name="pur2_percentage[]" id="pur2_percentage' + i + '" onchange="rowTotal(' + i + ')" value="0" step="any" required>' +
						'<input type="hidden" class="form-control" name="weight_per_piece[]" id="weight_per_piece' + i + '" value="0" step="any" required>' +
					'</td>' +
					'<td>' +
						'<input type="number" class="form-control" id="pur2_qty' + i + '" value="0" step="any" disabled>' +
						'<input type="hidden" class="form-control" name="pur2_qty[]" id="pur2_qty_show' + i + '" value="0">' +
					'</td>' +
					'<td><input type="number" class="form-control" id="amount' + i + '" value="0" step="any" disabled></td>' +
					'<td>' +
						'<input type="date" disabled class="form-control" id="pur2_price_date' + i + '">' +
						'<input type="hidden" class="form-control" name="pur2_price_date[]" id="pur2_price_date_show' + i + '">' +
					'</td>' +
					'<td style="vertical-align: middle;"><button type="button" onclick="removeRow(this)" class="btn btn-danger" tabindex="-1"><i class="fas fa-times"></i></button></td>';

				index++;
				recountItems();
				$('#item_name' + i).select2();
			}

			function addNewRow_btn() {
				addNewRow();
				// Focus the code field of the last row (the new one, or the existing blank one)
				$('#Quotation2Table tr:last').find('input[name="item_cod[]"]').focus();
			}

			function getItemDetails(row_no, option) {
				var itemId;
				if (option == 1) {
					itemId = document.getElementById("item_cod" + row_no).value;
				} else {
					itemId = document.getElementById("item_name" + row_no).value;
				}

				if (!itemId) {
					return;
				}

				$.ajax({
					type: "GET",
					url: "/item2/detail",
					data: { id: itemId },
					success: function (result) {
						if (!result || !result.length) {
							alert("Item not found");
							$('#item_cod' + row_no).val('');
							return;
						}

						$('#item_cod' + row_no).val(result[0]['it_cod']);
						$('#item_name' + row_no).val(result[0]['it_cod']).select2();
						$('#remarks' + row_no).val(result[0]['item_remark']);
						$('#pur2_per_unit' + row_no).val(result[0]['sales_price']);
						$('#pur2_price_date' + row_no).val(result[0]['sale_rate_date']);
						$('#pur2_price_date_show' + row_no).val(result[0]['sale_rate_date']);
						$('#weight_per_piece' + row_no).val(result[0]['weight']);

						CalculateRowWeight(row_no); // recalculates weight, amount and totals

						// Add a fresh row only when the row just filled is the last one
						if ($('#item_cod' + row_no).closest('tr').is(':last-child')) {
							addNewRow();
						}
					},
					error: function () {
						alert("Error while loading item details");
					}
				});
			}

			function getCOADetails() {
				var coaId = document.getElementById("coa_name").value;

				$.ajax({
					type: "GET",
					url: "/coa/detail",
					data: { id: coaId },
					success: function (result) {
						if (!result || !result.length) {
							return;
						}
						$('#address').val(result[0]['address']);
						$('#cash_pur_phone').val(result[0]['phone_no']);
						$('#remarks').val(result[0]['remarks']);
					},
					error: function () {
						alert("Error while loading account details");
					}
				});
			}

			function rowTotal(row) {
				var qty = num($('#pur2_qty2_' + row).val());
				var salesPrice = num($('#pur2_per_unit' + row).val());
				var percent = num($('#pur2_percentage' + row).val());
				var length = num($('#pur2_len' + row).val());
				var weightPerPiece = num($('#weight_per_piece' + row).val());

				var amount = ((qty * salesPrice) + ((qty * salesPrice) * (percent / 100))) * length;
				var weight = qty * weightPerPiece;

				$('#amount' + row).val(amount);
				$('#pur2_qty' + row).val(weight);
				$('#pur2_qty_show' + row).val(weight);

				tableTotal();
			}

			function tableTotal() {
				var totalAmount = 0;
				var totalWeight = 0;
				var totalQuantity = 0;
				var table = document.getElementById('myTable').getElementsByTagName('tbody')[0];

				for (var i = 0; i < table.rows.length; i++) {
					var currentRow = table.rows[i];
					totalAmount += num(currentRow.cells[8].querySelector('input').value);
					totalWeight += num(currentRow.cells[7].querySelector('input').value);
					totalQuantity += num(currentRow.cells[3].querySelector('input').value);
				}

				$('#totalAmount').val(totalAmount.toFixed());
				$('#total_weight').val(Number(totalWeight.toFixed(3)));
				$('#total_quantity').val(Number(totalQuantity.toFixed(3)));

				netTotal();
			}

			function netTotal() {
				var total = num($('#totalAmount').val());
				var convanceCharges = num($('#convance_charges').val());
				var labourCharges = num($('#labour_charges').val());
				var billDiscount = num($('#bill_discount').val());

				var net = (total + convanceCharges + labourCharges - billDiscount).toFixed(0);
				var formattedNet = formatNumberWithCommas(net);
				document.getElementById("netTotal").innerHTML = '<span class="text-4 text-danger">' + formattedNet + '</span>';
				$('#net_amount').val(net);

				var billPerc = total > 0 ? ((billDiscount / total) * 100).toFixed() : '0';
				$('#bill_perc').val(billPerc + ' %');
			}

			function formatNumberWithCommas(number) {
				return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			}

			function CalculateRowWeight(row) {
				var qty = num($('#pur2_qty2_' + row).val());
				var weightPerPiece = num($('#weight_per_piece' + row).val());

				$('#pur2_qty' + row).val(qty * weightPerPiece);
				rowTotal(row);
			}

			// Enable / disable manual editing of the Sale Inv# field
			document.getElementById('edit-sale-inv').addEventListener('click', function () {
				var inputField = document.getElementById('sale-inv-no');
				if (inputField.disabled) {
					inputField.disabled = false;
					inputField.focus();
					this.textContent = "Disable";
				} else {
					inputField.disabled = true;
					this.textContent = "Enable";
				}
			});

			// Keep the hidden copy in sync with the visible Sale Inv# field
			document.getElementById('sale-inv-no').addEventListener('input', function () {
				document.getElementById('hidden-sale-inv-no').value = this.value;
			});
		</script>
	</body>
</html>