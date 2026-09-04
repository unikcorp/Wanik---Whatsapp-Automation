"use strict";

var slider = document.getElementById('slider');
var startSec = 10;
var endSec = 60;

noUiSlider.create(slider, {
	start: [10, 60],
	connect: true,
	range: {
		'min': 1,
		'max': 200
	}
});

slider.noUiSlider.on('update', function(values, handle) {
	console.log(values)
	startSec = values[0];
	endSec = values[1];

	$('#start_time').html(startSec)
	$('#end_time').html(endSec)

});

const maxlenght= 1000;
const base_url= $('#base_url').val();
const csrf = $("input[name=_token]").val();
const form_link=$('#bulk_message_link').val();
const queue_store_link=$('#bulk_queue_store_link').val();
const queue_destroy_base=$('#bulk_queue_destroy_base').val();

$.ajaxSetup({
	headers: {
		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	}
});

var rowFiles={};
var queuedAttachments={};

var deviceNames={};
$('#device_custom option, #device_import option').each(function(){
	if ($(this).val()) {
		deviceNames[$(this).val()]=$(this).text();
	}
});

$('.csv').on('change',function(){
	$('.tbody').html('');	
	var files = event.target.files;
	var file = files[0];


	var reader = new FileReader();
	reader.readAsText(file);
	reader.onload = function(event){
		var csv = event.target.result;
		var data = $.csv.toArrays(csv);
		var totalRows=data.length;

		
		var rows= $('.rows').length;

		let device=$('#device_import').val();
		let device_number=$("#device_import option:selected").text();
		var isCrossed = false;

		$.each(data, function (key, item) 
		{

			var is_valid = true;

			if (isExist(item[0]) == false) {
				is_valid = false;
			}

			
			if (is_valid == true) {
				key = rows++;
				var html=`<tr class="row${key} rows" data-row="${key}">

				<td class="col-3"><span class="receiver_user">${item[0]}</span>
				<a href="javascript:void(0)" class="btn btn-outline-primary edit-row btn-sm edit_btn_${key}" data-row="${key}"><i class="fa fa-edit"></i></a>
				<a href="javascript:void(0)" data-target=".row${key}" class="btn btn-outline-danger remove btn-sm remove_btn_${key}"><i class="fa fa-trash"></i></a>
				<input type="hidden" name="phone" value="${item[0]}" class="number_${key}" required="">
				<input type="hidden" name="queue_id" value="" class="queue_${key}">
				</td>
				<td class="col-2">
				<span class="device_label_${key}">${device_number}</span>
				<input type="hidden" name="device" value="${device}" class="device_${key}" required="">
				</td>
				<td class="col-5"><textarea class="form-control message_${key}" name="message" required="">${item[1]}</textarea><span class="file_tag_${key}"></span></td>
				<td class="col-2"><span class="badge badge-warning badge_${key}">Waiting</span></td>

				</tr>`;

				$('.tbody').append(html);
			}

		});
		$('.total_records').html($('.rows').length);

		
	}
});

function deleteRow(rowKey) {
	delete rowFiles[rowKey];
	delete queuedAttachments[rowKey];

	var queueId=$('.queue_'+rowKey).val();
	if (queueId) {
		$.ajax({
			type: 'DELETE',
			url: queue_destroy_base+'/'+queueId,
			dataType: 'json'
		});
	}

	$('.row'+rowKey).remove();
}

$(document).on('click','.delete_all_rows',function(){
	$('.rows').each(function(){
		deleteRow($(this).data('row'));
	});

	$('.total_records').html($('.rows').length);
	ToastAlert('success', 'All rows deleted');
});

$(document).on('click','.remove',function(){
	var row=$(this).data('target');
	var rowKey=$(row).data('row');
	delete rowFiles[rowKey];
	delete queuedAttachments[rowKey];

	var queueId=$('.queue_'+rowKey).val();
	if (queueId) {
		$.ajax({
			type: 'DELETE',
			url: queue_destroy_base+'/'+queueId,
			dataType: 'json'
		});
	}

	$(row).remove();
	$('.total_records').html($('.rows').length);
});

$(document).on('click','.edit-row',function(){
	var rowKey=$(this).data('row');

	$('#edit_row_key').val(rowKey);
	$('#edit_to').val($('.number_'+rowKey).val());
	$('#edit_device').val($('.device_'+rowKey).val());
	$('#edit_message').val($('.message_'+rowKey).val());
	$('#edit_file').val('');

	var existingFile = rowFiles[rowKey];
	var existingAttachment = queuedAttachments[rowKey];
	if (existingFile) {
		$('#edit_current_file').html('Current file: <strong>'+existingFile.name+'</strong> (leave empty to keep it)').show();
	} else if (existingAttachment) {
		$('#edit_current_file').html('Current file: <strong>'+existingAttachment.split('/').pop()+'</strong> (leave empty to keep it)').show();
	} else {
		$('#edit_current_file').html('').hide();
	}

	$('#editRecord').modal('show');
});

$(document).on('click','.save_edit_row',function(){
	var rowKey=$('#edit_row_key').val();
	var phone=$('#edit_to').val();
	var device=$('#edit_device').val();
	var deviceLabel=$('#edit_device option:selected').text();
	var message=$('#edit_message').val();
	var file=$('#edit_file')[0].files[0] || null;

	if (!phone || !device || !message) {
		ToastAlert('error', 'Please fill the number, device and message');
		return;
	}

	$('.row'+rowKey+' .receiver_user').text(phone);
	$('.number_'+rowKey).val(phone);
	$('.device_'+rowKey).val(device);
	$('.device_label_'+rowKey).text(deviceLabel);
	$('.message_'+rowKey).val(message);

	if (file) {
		rowFiles[rowKey]=file;
		delete queuedAttachments[rowKey];
		$('.file_tag_'+rowKey).html(`<br><span class="badge badge-info">${file.name}</span>`);
	}

	$('.badge_'+rowKey).removeClass('badge-danger').addClass('badge-warning').html('Waiting').attr('title','');

	var queueId=$('.queue_'+rowKey).val();
	if (queueId) {
		var updateData=new FormData();
		updateData.append('_method','PUT');
		updateData.append('phone',phone);
		updateData.append('device',device);
		updateData.append('message',message);
		if (file) {
			updateData.append('file',file);
		}

		$.ajax({
			type: 'POST',
			url: queue_destroy_base+'/'+queueId,
			data: updateData,
			processData: false,
			contentType: false,
			dataType: 'json',
			success: function(response){
				if (response.attachment) {
					queuedAttachments[rowKey]=response.attachment;
				}
			}
		});
	}

	$('#editRecord').modal('hide');
	ToastAlert('success', 'Row updated');
});

function renderInitialQueue() {
	var initialQueue=[];
	try {
		initialQueue=JSON.parse($('#initial_queue_data').val() || '[]');
	} catch (e) {
		initialQueue=[];
	}

	if (!initialQueue.length) {
		return;
	}

	var rows=$('.rows').length;

	$.each(initialQueue, function (index, item) {
		rows++;
		var key=rows;
		var isFailed=item.status == 'failed';
		var badgeClass=isFailed ? 'badge-danger' : 'badge-warning';
		var badgeText=isFailed ? 'Request Failed :(' : 'Waiting';
		var deviceLabel=deviceNames[item.device_id] || '';
		var fileTag='';

		if (item.attachment) {
			queuedAttachments[key]=item.attachment;
			var fileName=item.attachment.split('/').pop();
			fileTag=`<br><span class="badge badge-info">${fileName}</span>`;
		}

		var html=`<tr class="row${key} rows" data-row="${key}">

		<td class="col-3"><span class="receiver_user">${item.phone}</span>
		<a href="javascript:void(0)" class="btn btn-outline-primary edit-row btn-sm edit_btn_${key}" data-row="${key}"><i class="fa fa-edit"></i></a>
		<a href="javascript:void(0)" data-target=".row${key}" class="btn btn-outline-danger remove btn-sm remove_btn_${key}"><i class="fa fa-trash"></i></a>
		<input type="hidden" name="phone" value="${item.phone}" class="number_${key}" required="">
		<input type="hidden" name="queue_id" value="${item.id}" class="queue_${key}">
		</td>
		<td class="col-2">
		<span class="device_label_${key}">${deviceLabel}</span>
		<input type="hidden" name="device" value="${item.device_id}" class="device_${key}" required="">
		</td>
		<td class="col-5"><textarea class="form-control message_${key}" name="message" required="">${item.message}</textarea><span class="file_tag_${key}">${fileTag}</span></td>
		<td class="col-2"><span class="badge ${badgeClass} badge_${key}" title="${item.error_message || ''}">${badgeText}</span></td>

		</tr>`;

		$('.tbody').append(html);
	});

	$('.total_records').html($('.rows').length);

	if ($('.rows').length > 0) {
		ToastAlert('error', 'Some numbers from a previous batch were not sent. Reconnect your device if needed and click Send Now to continue.');
	}
}

renderInitialQueue();


$(document).on('click','.add_custom_row',function(){
	var is_valid=true;

	if ($('#to').val() == null || $('#to').val() == '') {
		is_valid=false;
		$('.to_alert').show();
	}
	else{
		$('.to_alert').hide();	
	}

	if ($('#wa_message').val() == null || $('#wa_message').val() == '') {
		is_valid=false;
		$('.message_alert').show();
	}

	else{
		$('.message_alert').hide();	
	}

	let device=$('#device_custom').val();
	let device_number=$("#device_custom option:selected").text();;
	var attachedFile=$('#wa_file')[0].files[0] || null;

	if (isExist($('#to').val()) == false) {
		is_valid = false;
	}

	if (is_valid == true) {
		var numbers = $('#to').val();
		var numbersArr = numbers.split(",");

		console.log(numbersArr);

		$(numbersArr).each(function (numberKey, number){
			var numberWithSpace = number;
			var numberWitOutSpace = numberWithSpace.replace(/\s/g, "");
			var parsedPhone = parseInt(numberWitOutSpace);



			if (!isNaN(parsedPhone) && parsedPhone.toString() === number) {
				console.log(parsedPhone);
				if (isExist(parsedPhone)) {
					var rows= $('.rows').length;
					rows++;

					if (attachedFile) {
						rowFiles[rows] = attachedFile;
					}

					var fileTag = attachedFile ? `<br><span class="badge badge-info">${attachedFile.name}</span>` : '';

					var html=`<tr class="row${rows} rows" data-row="${rows}">

					<td class="col-3"><span class="receiver_user">${parsedPhone}</span>
					<a href="javascript:void(0)" class="btn btn-outline-primary edit-row btn-sm edit_btn_${rows}" data-row="${rows}"><i class="fa fa-edit"></i></a>
					<a href="javascript:void(0)" data-target=".row${rows}" class="btn btn-outline-danger remove btn-sm remove_btn_${rows}"><i class="fa fa-trash"></i></a>
					<input type="hidden" name="phone" value="${parsedPhone}" class="number_${rows}" required="">
					<input type="hidden" name="queue_id" value="" class="queue_${rows}">
					</td>
					<td class="col-2">
					<span class="device_label_${rows}">${device_number}</span>
					<input type="hidden" name="device" value="${device}" class="device_${rows}" required="">
					</td>
					<td class="col-5"><textarea class="form-control message_${rows}" name="message" required="">${$('#wa_message').val()}</textarea><span class="file_tag_${rows}">${fileTag}</span></td>
					<td class="col-2 "><span class="badge badge-warning badge_${rows}">Waiting</span></td>

					</tr>`;

					$('.tbody').append(html);

					$('.total_records').html($('.rows').length);
				}
			}


		});

		$('#to').val('');
		$('#wa_message').val('');
		$('#wa_file').val('');
		ToastAlert('success','New Contact Added Successfully');
	}
	


});

var sendble_rows=[];
function arrayRemove(value) { 
	
	sendble_rows =  sendble_rows.filter(function(ele){ 
		return ele != value; 
	});
}

function isExist(to) {
	var is_valid = true;
	var is_crossed= false;

	var rows=0;
	$('.receiver_user').each(function (key, item){
		if ($(this).text().replace(' ','') == to) {
			ToastAlert('error',`(${to}) contact number already added`);
			is_valid = false;
		}
		else{
			rows++;
			if (rows >= maxlenght) {
				is_valid = false;
				ToastAlert('error','Maximum Sender Limit is '+maxlenght)
			}
		}
	});

	return is_valid;
}

$(document).on('click','.send_now',function(){

	var unqueuedRows={};

	$('.rows').each(function(index, row){
		var rowKey=$(this).data('row');
		sendble_rows.push(rowKey);

		if ($('.queue_'+rowKey).val() == '') {
			unqueuedRows[rowKey]={
				phone: $('.number_'+rowKey).val(),
				device: $('.device_'+rowKey).val(),
				message: $('.message_'+rowKey).val()
			};
		}
	});

	if (sendble_rows.length == 0) {
		$('.send_now').removeAttr('disabled');
		ToastAlert('error', 'No Record Avaible For Sent A Request');
		return;
	}

	$('.send_now').attr('disabled','disable');

	if ($.isEmptyObject(unqueuedRows)) {
		submitRequests(sendble_rows[0]);
		return;
	}

	var queueData=new FormData();
	$.each(unqueuedRows, function(rowKey, row){
		queueData.append('rows['+rowKey+'][phone]', row.phone);
		queueData.append('rows['+rowKey+'][device]', row.device);
		queueData.append('rows['+rowKey+'][message]', row.message);
		if (rowFiles[rowKey]) {
			queueData.append('files['+rowKey+']', rowFiles[rowKey]);
		}
	});

	$.ajax({
		type: 'POST',
		url: queue_store_link,
		data: queueData,
		processData: false,
		contentType: false,
		dataType: 'json',
		success: function(response){
			$.each(response.ids, function(rowKey, id){
				$('.queue_'+rowKey).val(id);
			});
			submitRequests(sendble_rows[0]);
		},
		error: function(){
			$('.send_now').removeAttr('disabled');
			ToastAlert('error', 'Could not save the batch, please try again');
		}
	});

});

$('#device_import').on('change',function(){
	$(this).val() != '' ? $('.csv_row').show() : $('.csv_row').hide();
});

$('#selectall').on('change',function(){
	
	if ($(this).is(':checked')) {
		$('.receivers-list').hide();
	}else{
		
		$('.receivers-list').show()
	}  

});

$('.contact-list-form').on('submit',function(e){
	e.preventDefault();
	var contacts = $('#wa-contacts').find(':selected').data('contacts');
	

	var contactsNumbers = [];

	$(contacts).each(function (index, row) { 
		
		contactsNumbers.push(row.phone);
	});
	

	if (contactsNumbers.length == 0) {
		ToastAlert('error','No receivers found');
		
		return false;
	}


	var rows= $('.rows').length;

	let device=$('#wa-device').val();
	let device_number=$("#wa-device option:selected").text();
	var isCrossed = false;

	$.each(contactsNumbers, function (key, item) 
	{

		var is_valid = true;

		if (isExist(item) == false) {
			is_valid = false;
		}

		
		if (is_valid == true) {
			key = rows++;
			var html=`<tr class="row${key+1000} rows" data-row="${key+1000}">

			<td class="col-3"><span class="receiver_user">${item}</span>
			<a href="javascript:void(0)" class="btn btn-outline-primary edit-row btn-sm edit_btn_${key+1000}" data-row="${key+1000}"><i class="fa fa-edit"></i></a>
			<a href="javascript:void(0)" data-target=".row${key+1000}" class="btn btn-outline-danger remove btn-sm remove_btn_${key+1000}"><i class="fa fa-trash"></i></a>
			<input type="hidden" name="phone" value="${item}" class="number_${key+1000}" required="">
			<input type="hidden" name="queue_id" value="" class="queue_${key+1000}">
			</td>
			<td class="col-2">
			<span class="device_label_${key+1000}">${device_number}</span>
			<input type="hidden" name="device" value="${device}" class="device_${key+1000}" required="">
			</td>
			<td class="col-5"><textarea class="form-control message_${key+1000}" name="message" required="">${$('#wa_temp_message').val()}</textarea><span class="file_tag_${key+1000}"></span></td>
			<td class="col-2"><span class="badge badge-warning badge_${key+1000}">Waiting</span></td>

			</tr>`;

			$('.tbody').append(html);
		}

	});
	$('.total_records').html($('.rows').length);

	
})

var total_sent=0;

function submitRequests(param) {
	
	const phone_num=$('.number_'+param).val();
	const message=$('.message_'+param).val();
	const device=$('.device_'+param).val();
	const queue_id=$('.queue_'+param).val();

	if (phone_num == '') {
		$('.send_now').removeAttr('disabled');
		return ToastAlert('error', 'Add an whatsapp phone number');
	}
	if (message == '') {
		$('.send_now').removeAttr('disabled');
		return ToastAlert('error', 'Add some Message');
	}
	if (device == '') {
		$('.send_now').removeAttr('disabled');
		return ToastAlert('error', 'Select a device');
	}

	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});

	var attachedFile = rowFiles[param] || null;
	var ajaxData, ajaxProcessData, ajaxContentType;

	if (attachedFile) {
		ajaxData = new FormData();
		ajaxData.append('phone', phone_num);
		ajaxData.append('device', device);
		ajaxData.append('message', message);
		ajaxData.append('file', attachedFile);
		ajaxData.append('queue_id', queue_id);
		ajaxProcessData = false;
		ajaxContentType = false;
	}
	else {
		ajaxData = {phone: phone_num, device:device, message:message, queue_id:queue_id};
		ajaxProcessData = true;
		ajaxContentType = 'application/x-www-form-urlencoded; charset=UTF-8';
	}

	$.ajax({
		type: 'POST',
		url: form_link,
		data: ajaxData,
		processData: ajaxProcessData,
		contentType: ajaxContentType,
		dataType: 'json',
		beforeSend: function() {
			$('.message_'+param).attr('disabled','disable');
			$('.badge_'+param).html('Sending....');
			$('.send_now').attr('disabled','disable');
			$('#add_record').attr('disabled','disable');
			$('#import_record').attr('disabled','disable');
		},
		success: function(response){

			delete rowFiles[param];
			arrayRemove(param);
			$('.badge_'+param).removeClass('badge-warning');
			$('.badge_'+param).removeClass('badge-danger');
			$('.badge_'+param).addClass('badge-success');
			$('.badge_'+param).html('Sent..');
			$('.remove_btn_'+param).remove();
			$('.edit_btn_'+param).remove();
			$('.row'+param).removeClass('rows');
			$('.number_'+param).removeClass('number_'+param);
			$('.message_'+param).removeClass('message_'+param);

			if (sendble_rows.length != 0) {


				var randomTime = Math.floor(Math.random() * Math.floor(endSec - startSec + 1)) + startSec/2;

				setTimeout(function() {

					submitRequests(sendble_rows[0]);
					console.log(randomTime)
				}, randomTime * 1000);

			}
			else {
				$('.send_now').removeAttr('disabled');
			}
			total_sent++;
			$('.total_sent').text(total_sent);

			$('#add_record').removeAttr('disabled');
			$('#import_record').removeAttr('disabled');

		},
		error: function(xhr, status, error)
		{

			$('.message_'+param).removeAttr('disabled');
			$('.badge_'+param).removeClass('badge-warning');
			$('.badge_'+param).addClass('badge-danger');
			$('.badge_'+param).html('Request Failed :(');
			$('#add_record').removeAttr('disabled');
			$('#import_record').removeAttr('disabled');
			//Notify('error', xhr);
			arrayRemove(param);

			if (xhr.status == 404) {
				ToastAlert('error', 'Device disconnected. Please reconnect the device (rescan QR) and click Send Now again to continue with the remaining numbers.');
				$('.send_now').removeAttr('disabled');
				total_sent++;
				return;
			}

			$('.send_now').attr('disabled','disable');
			if (sendble_rows.length != 0) {


				var randomTime = Math.floor(Math.random() * Math.floor(endSec - startSec + 1)) + startSec/2;

				setTimeout(function() {

					submitRequests(sendble_rows[0]);
					console.log(randomTime)

				}, randomTime * 1000);
			}
			else {
				$('.send_now').removeAttr('disabled');
			}
			total_sent++;
		}
	});
}