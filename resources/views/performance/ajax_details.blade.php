<h3> Employee's performance data <a href="{{url('/performance/create?user='.$user_id)}}" target="_blank"><i class="fa fa-plus"></i></a></h3> 
 <table class="table" id="form_data">
                                    <thead>
                                    <tr>
                                    <th>Employee Name</th>
                                    <th>Date of Review</th>
                                    <th>Position</th>
                                    <th>Date of Last Review</th>
                                    <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($data as $value)
                                    <tr>
                                    <td>{{$value->employee_name}}</td>
                                    <td>{{$value->date_of_review}}</td>
                                    <td>{{$value->position}}</td>
                                    <td>{{$value->date_of_last_review}}</td>
                                    <td><a href="{{url('/performance/view')}}/{{base64_encode($value->id)}}" target="_blank"><i class="fa fa-eye"></i></a>
                                    <form method="POST" action="{{ route('delete_performance', base64_encode($value->id)) }}" style="display:inline" onsubmit="return confirm('Are you sure, you want to delete this record')">@csrf @method('DELETE')<button type="submit" class="btn btn-link p-0" title="Delete"><i class="fa fa-trash"></i></button></form>
                                    </td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>