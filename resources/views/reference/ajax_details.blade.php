<h3> Employee's reference data <a href="{{url('/reference/create?user='.$user_id)}}" target="_blank"><i class="fa fa-plus"></i></a></h3>
<table class="table" id="form_data">
                                    <thead>
                                    <tr>
                                    <th>Name of Applicant</th>
                                    <th>Date</th>
                                    <th>Position Applied For</th>
                                    <th>Referee’s Name</th>
                                    <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($data as $value)
                                    <tr>
                                    <td>{{$value->name}}</td>
                                    <td>{{$value->date}}</td>
                                    <td>{{$value->post_applied_for}}</td>
                                    <td>{{$value->referees_name}}</td>
                                    <td><a href="{{url('/reference/view')}}/{{base64_encode($value->id)}}" target="_blank"><i class="fa fa-eye"></i></a>
                                    <form method="POST" action="{{ route('delete_reference', base64_encode($value->id)) }}" style="display:inline" onsubmit="return confirm('Are you sure, you want to delete this record')">@csrf @method('DELETE')<button type="submit" class="btn btn-link p-0" title="Delete"><i class="fa fa-trash"></i></button></form>
                                    </td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>