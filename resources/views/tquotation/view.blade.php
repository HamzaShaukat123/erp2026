@include('../layouts.header')
	<body>
		<section class="body">
			<div class="inner-wrapper">
				<section role="main" class="content-body" style="margin:0px;padding:75px 10px !important">
					@include('../layouts.pageheader')

					@php
						// Totals are calculated once, before rendering
						$subtotal = 0;
						$total_quantity = 0;
						$total_weight = 0;
						$rows = [];

						foreach ($pur2 as $pur2_item) {
							$qty      = (float) $pur2_item->Sales_qty2;
							$price    = (float) $pur2_item->sales_price;
							$percent  = (float) $pur2_item->discount;
							$length   = (float) $pur2_item->length;
							$weightPc = (float) $pur2_item->weight_pc;

							$base      = $qty * $price;
							$rowAmount = ($base + ($base * ($percent / 100))) * $length;

							$subtotal       += $rowAmount;
							$total_quantity += $qty;
							$total_weight   += $qty * $weightPc;

							$rows[] = ['item' => $pur2_item, 'amount' => $rowAmount];
						}

						$labourCharges   = (float) ($pur->LaborCharges ?? 0);
						$conveyCharges   = (float) ($pur->ConvanceCharges ?? 0);
						$billDiscount    = (float) ($pur->Bill_discount ?? 0);
						$netamount       = round($subtotal + $labourCharges + $conveyCharges - $billDiscount);
					@endphp

                    <section class="card">
						<div class="card-body">
							<div class="invoice">
								<header class="clearfix">
									<div class="row">
										<div class="col-8 mt-3 mb-3">
											<h2 class="h2 mt-0 mb-1" style="color:#17365D">Quotation NO:</h2>
											<h4 class="h4 m-0 text-dark font-weight-bold">{{$pur->prefix}}{{$pur->Sale_inv_no}}</h4>
										</div>
										<div class="col-4 text-end mt-3 mb-3">
											<div class="ib">
												<img width="100px" src="/assets/img/logo.png" alt="MFI Logo" />
											</div>
										</div>
									</div>
								</header>

								<div class="bill-info">
									<div class="row">
										<div class="col-md-7">
											<div class="bill-to">
												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">Date: &nbsp </span>
													<span style="font-weight:400;color:black" class="value">  {{\Carbon\Carbon::parse($pur->sa_date)->format('d-m-y')}}</span>
												</h4>

												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">To: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->ac_name}}</span>
												</h4>

												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">Address: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->address}}</span>
												</h4>

												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">Phone No: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->phone_no}}</span>
												</h4>
												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">PO NO: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->pur_ord_no}}</span>
												</h4>
											</div>
										</div>
										<div class="col-md-5">
											<div class="bill-data">
												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">Dispatch From: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->disp_to}}</span>
												</h4>
												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">Name Of Person: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->Cash_pur_name}}</span>
												</h4>

												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">Person Address: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->cash_Pur_address}}</span>
												</h4>

												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">Sale Inv No: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->sales_against}}</span>
												</h4>
												<h4 class="mb-0 h6 mb-1 text-dark font-weight-semibold">
													<span style="color:#17365D">Remarks: &nbsp </span>
													<span style="font-weight:400;color:black" class="value"> {{$pur->Sales_Remarks}}</span>
												</h4>
											</div>
										</div>
									</div>
								</div>

								<table class="table table-responsive-md invoice-items table-striped" style="overflow-x: auto;">
									<thead>
										<tr class="text-dark">
											<th width="4%" class="font-weight-semibold" style="color:#17365D">S.No</th>
											<th width="24%" class="font-weight-semibold" style="color:#17365D">Item Name</th>
											<th width="22%" class="font-weight-semibold" style="color:#17365D">Remarks</th>
											<th class="text-center font-weight-semibold" style="color:#17365D">Qty</th>
											<th class="text-center font-weight-semibold" style="color:#17365D">Price/Unit</th>
											<th class="text-center font-weight-semibold" style="color:#17365D">Length</th>
											<th class="text-center font-weight-semibold" style="color:#17365D">%</th>
											<th class="text-center font-weight-semibold" style="color:#17365D">Amount</th>
										</tr>
									</thead>
									<tbody>
										@foreach($rows as $key => $row)
										<tr>
											<td>{{$key+1}}</td>
											<td class="font-weight-semibold text-dark">{{$row['item']->item_name}}</td>
											<td>{{$row['item']->remarks}}</td>
											<td class="text-center">{{$row['item']->Sales_qty2}}</td>
											<td class="text-center">{{$row['item']->sales_price}}</td>
											<td class="text-center">{{$row['item']->length}}</td>
											<td class="text-center">{{$row['item']->discount}}</td>
											<td class="text-center">{{number_format($row['amount'], 2)}}</td>
										</tr>
										@endforeach
									</tbody>
								</table>

								<div class="row" style="justify-content: space-between">
									<div class="col-12 col-md-6">
										<table class="table h6 text-dark">
											<tbody>
												<tr class="b-top-0">
													<td colspan="2" style="color:#17365D">Total Quantity</td>
													<td class="text-left">{{ rtrim(rtrim(number_format($total_quantity, 3, '.', ''), '0'), '.') }}</td>
												</tr>
												<tr>
													<td colspan="2" style="color:#17365D">Total Weight(KGs)</td>
													<td class="text-left">{{ rtrim(rtrim(number_format($total_weight, 3, '.', ''), '0'), '.') }}</td>
												</tr>

											</tbody>
										</table>
										<h3 class="d-none d-md-block number-in-words" style="color:#17365D; text-decoration: underline;"></h3>

										<h2 class="mb-0 h6 mb-1 text-dark font-weight-semibold d-none d-md-block">
											<span style="color:#17365D; font-size:20px; font-weight:bold; font-style:italic; text-decoration:underline;">
												Terms And Conditions:&nbsp
											</span><br><br>
											<span style="font-weight:400;color:rgb(224, 8, 8);white-space: pre-wrap;word-wrap: break-word;" class="value">{{ $pur->tc }}</span>
										</h2>
									</div>
									<div class="col-12 col-md-4">
										<table class="table h6 text-dark">
											<tbody>
												<tr class="b-top-0">
													<td colspan="2" style="color:#17365D">Subtotal</td>
													<td class="text-left">{{ number_format($subtotal, 2) }}</td>
												</tr>
												<tr>
													<td colspan="2" style="color:#17365D">Labour Charges</td>
													<td class="text-left" style="color:#17365D">{{ number_format($labourCharges, 2) }} PKR</td>
												</tr>
												<tr>
													<td colspan="2" style="color:#17365D">Conveyance Charges</td>
													<td class="text-left">{{ number_format($conveyCharges, 2) }} PKR</td>
												</tr>
												<tr>
													<td colspan="2" style="color:#17365D">Discount</td>
													<td class="text-left">{{ number_format($billDiscount, 2) }} PKR</td>
												</tr>
												<tr class="h5">
													<td colspan="2" style="color:#17365D">Net Amount</td>
													<td class="text-left text-danger" style="font-weight:700">{{number_format($netamount)}} PKR</td>
												</tr>
											</tbody>
										</table>
									</div>
									<div class="col-12">
										<h3 class="d-block d-md-none number-in-words" style="color:#17365D; text-decoration: underline;"></h3>
										<h2 class="mb-0 h6 mb-1 text-dark font-weight-semibold d-block d-md-none">
											<span style="color:#17365D; font-size:20px; font-weight:bold; font-style:italic; text-decoration:underline;">
												Terms And Conditions:&nbsp
											</span><br><br>
											<span style="font-weight:400;color:rgb(224, 8, 8);white-space: pre-wrap;word-wrap: break-word;" class="value">{{ $pur->tc }}</span>
										</h2>
										<div class="text-end">
											<a href="{{ route('all-tquotation') }}" class="btn btn-primary mt-2 mb-2"> <i class="fas fa-arrow-left"></i> Back</a>
											<a href="{{ route('edit-tquotation', $pur->Sale_inv_no) }}" class="btn btn-warning mt-2 mb-2"> <i class="fas fa-edit"></i> Edit</a>
											<a class="btn btn-danger mt-2 mb-2 mb-1 mt-1 me-1 modal-with-zoom-anim ws-normal" onclick="setPrintId({{$pur->Sale_inv_no}})" href="#printModal"><i class="fas fa-print"></i> Print</a>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div id="printModal" class="zoom-anim-dialog modal-block modal-block-danger mfp-hide" style="max-width: 350px;">
							<form method="get" action="{{ route('print-tqout-invoice') }}" target="_blank">
								<section class="card">
									<header class="card-header">
										<h2 class="card-title">Select Print Format</h2>
									</header>
									<div class="card-body">
										<div class="modal-wrapper">
											<select data-plugin-selecttwo class="form-control select2-js" autofocus name="print_type" required>
												<option value="" disabled selected>Select Print Format</option>
												<option value="1" >Show All</option>
												<option value="2" >Exclude Item Length</option>
												<option value="3" >Only Quantity &amp; Price</option>
												<option value="4" >Only Weight &amp; Quantity</option>
											</select>
											<input type="hidden" name="print_sale2" id="printID" >
										</div>
									</div>
									<footer class="card-footer">
										<div class="row">
											<div class="col-md-12 text-end">
												<button type="submit" class="btn btn-danger">Print</button>
												<button type="button" class="btn btn-default modal-dismiss">Cancel</button>
											</div>
										</div>
									</footer>
								</section>
							</form>
						</div>
					</section>
				</section>
			</div>
		</section>

        @include('../layouts.footerlinks')

		<script>
			var netAmount = @json($netamount);

			// Fill both "amount in words" headings (desktop and mobile copies)
			(function () {
				var words = (typeof convertCurrencyToWords === 'function') ? convertCurrencyToWords(netAmount) : '';
				document.querySelectorAll('.number-in-words').forEach(function (el) {
					el.textContent = words;
				});
			})();

			function setPrintId(id) {
				$('#printID').val(id);
			}
		</script>
	</body>
</html>