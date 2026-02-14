<?php echo $header; ?><?php echo $column_left; ?>
<div id="content" class="container">

<form id="order_form">

<div class="panel panel-default">
<div class="panel-heading">
<h2 class="panel-title">Παραγγελία</h2>
 </div>
 <div class="panel-body">
 <div class="col-sm-3">
  <div class="form-group">
   <label class="control-label" for="input_name">Όνομα</label>
   <input type="text" value="" placeholder= "Όνομα" id="input_name" class="form-control" name="firstname"/>
  </div>
   <div class="form-group">
   <label class="control-label" for="input_lastname">Επίθετο</label>
   <input type="text" value="" placeholder= "Επίθετο"  class="form-control" name="lastname"/>
   </div>
  <div class="form-group">
   <label class="control-label" for="input_email">E-mail</label>
   <input type="email" value="" placeholder= "e-mail"  class="form-control" name="email" />
   </div>
  </div>
  <div class="col-sm-3">
  <div class="form-group">
   <label class="control-label" for="input_telephone">Τηλέφωνο</label>
   <input type="number" value="" placeholder= "Τηλέφωνο" id="input_telephone" class="form-control" name="phone"/>
  </div>
  <div class="form-group">
   <label class="control-label" for="input_address">Διεύθυνση</label>
   <input type="text" value="" placeholder= "Διεύθυνση" id="input_address" class="form-control" name="address" />
  </div>
  <div class="form-group">
   <label class="control-label" for="input_city">Πόλη</label>
   <input type="text" value="" placeholder= "Πόλη" id="input_city" class="form-control" name="city"/>
  </div>
  </div>
  <div class="col-sm-3">
  <div class="form-group">
   <label class="control-label" for="input_tk">Τ.Κ.</label>
   <input type="number" value="" placeholder= "Τ.Κ." id="input_tk" class="form-control" name="postcode" />
  </div>
  <div class="form-group">
   <label class="control-label" for="input_payment">Τρόπος Πληρωμής</label>
   <select name="payment" id="input_payment" class="form-control" >
    <option value="*"></option>
	<option value="0">Αντικαταβολή</option>
	<option value="1">Πιστωτική/Χρεωστική Κάρτα</option>
	<option value="2">Τραπεζική Κατάθεση</option>
   </select>
  </div>
  <div class="form-group">
   <label class="control-label" for="input_shipping">Τρόπος Αποστολής</label>
   <select name="shipping" id="input_shipping" class="form-control" >
    <option value="*"></option>
	<option value="0">Γενική Ταχυδρομική</option>
	<option value="1">Box Now</option>
   </select>
  </div>
  </div>

</div>

<div class="panel panel-default">
<div class="panel-heading">
<h2 class="panel-title">Προϊόντα παραγγελίας</h2>
 </div>
 <div class="panel-body">
 <div class="col-sm-6">
  <div class="form-group">
   <input type="text" value="" placeholder= "Αναζήτηση προϊόντος" id="find_model" class="form-control" />
  </div>
 </div>
</div>
</div>

 <table id="product_table" class="table table-bordered" style="display:none;">
  <thead>
   <tr>
    <th>Τιμή</th>
	<th>Κωδικός</th>
	<th>Περιγραφή</th>
	<th></th>
   </tr>
  </thead>
  <tbody id="product_data"></tbody>
 </table>

  <button onclick="getProduct()" type="button" id="btn" class="btn btn-info">Αναζήτηση</button>
 </div>
 
</form>


</div>

 <script type="text/javascript">
 
   
   function getProduct()
	{	
	    let code =  $('#find_model').val().trim();
		
		  if (code === '') {
			  alert('Δεν δώσατε κωδικό');
			  return;
		  }
		
		
		  $.ajax({
			type: 'POST',
			url: 'index.php?route=test/order_form/getProduct&token=<?php echo $token; ?>',
			dataType: 'json',
			data: { code: code},
			
			success: function(data) {

				    if(!data.model) {
						alert('Δεν βρέθηκε προϊόν');
						return;
					}
				 		 
			        let html = `
					<tr> 
						<td>${data.price}</td>
						<td>${data.model}</td>
						<td>${data.description}</td>
						<td>
						 <button type="button" class="btn btn-danger btn-sm remove">x</button>
						 <input type="hidden" name="products[]" value="${data.product_id}">
						<td>
					</tr>
					`;
				  
					$('#product_data').append(html); 
				    $('#product_table').show();
					$('#find_model').val('');
				 
					},
					
					error : function() {
						alert('Σφάλμα επικοινωνίας με τον server');
					}
						
					 
					      
                
			}); 
		
		
	}

$(document). on('click', '.remove', function() {
	$(this).closest('tr').remove();
	if ($('#product_data tr').length === 0) {
		$('#product_table').hide();
	}
});
		 
  
 </script>
 
	
<?php echo $footer; ?>


