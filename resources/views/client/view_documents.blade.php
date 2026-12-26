<div class="card">
<div class="card-body">
@php $arr = array('file_id', 'uploaded_by', 'category_id',  'reminder_status', 'client_id', 'id'); @endphp
<h2> User Document Details  <a href="javascript:void(0)" data-toggle="modal" data-target="#editUploadDocs"><i class="fa fa-edit"></i></a></h2>
<table class="table">
	
@foreach($documents as $k => $v)
@if(!in_array($k, $arr))
<tr>
<th>{{$k}}</th>
<td>{{$v}}</th>
</tr>
@endif
@endforeach

<tr>
<th>Uploaded By</th>
<td>
@php $uploaded_by = $documents->uploaded_by ? \App\Models\User::find($documents->uploaded_by) : null; @endphp
{{ $uploaded_by ? trim($uploaded_by->first_name.' '.$uploaded_by->last_name) : 'System' }}
</td>
</tr>
<tr>
<th>Files</th>
<td>
@if(is_array($files))
<table>
<tr>
<th>File Name</th>
<th>Issue Date</th>
<th>Expiry Date</th>
@foreach($files as $file)
</tr>
<td><a href="{{url('/')}}/{{$file->url}}" target="_blank">{{$file->file_name}}</a></td>
<td>{{$file->issue_date}}</td>
<td>{{$file->expiry_date}}</td>
<tr>
@endforeach
</tr>
</table>
@else
{{$files}}
@endif
<table>
<tr>
	<th></th>
</tr>

</table>
</td>
</tr>
</table>

</div>
</div>
@include('modals.client.modal-client_edit_upload_docs');