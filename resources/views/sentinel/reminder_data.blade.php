<table class="table">
<thead>
<tr><th>Name </th> <th>{{$name}}</th></tr>
<tr><th>Email </th> <th>{{$email}}</th></tr>
<tr><th>Subject </th> <th>{{$subject}}</th></tr>
<tr><th>Description </th> <th>{{$description}}</th></tr>
<tr><th>Type</th> <th>{{$type}}</th></tr>
<tr><th>Issue Date </th> <th>{{$issue_date}}</th></tr>
<tr><th>Expiry Date </th> <th>{{$expiry_date}}</th></tr>
<tr><th>File </th> <th><a href="{{url('/')}}{{$file_url}}" target="_blank">{{$file_name}}</a></th></tr>
</thead>
</table>