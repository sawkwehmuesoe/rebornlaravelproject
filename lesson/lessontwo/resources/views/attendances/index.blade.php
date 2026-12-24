@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">
            <div class="col-md-12">
                <form action="{{route('attendances.store')}}" method="POST">
                    {{ csrf_field() }}
                    
                    <div class="row align-items-end">

                        <div class="col-md-2 form-group">
                            <label for="classdate">Class Date<span class="text-danger">*</span></label>                            
                            <input type="date" name="classdate" id="classdate" class="form-control form-control-sm rounded-0" value="{{ $gettoday }}" />
                        </div>

                        <div class="col-md-2 form-group">
                            <label for="post_id">Class</label>                                   
                            <select name="post_id" id="post_id" class="form-select form-select-sm rounded-0" >
                                <option selected disabled>Choose a Class</option>
                                    @foreach($posts as $post)
                                        <option value="{{$post->id}}">{{$post->title}}</option>
                                    @endforeach
                            </select>
                        </div>                    


                        <div class="col-md-2 form-group">
                            <label for="attcode">Attendance Code<span class="text-danger">*</span></label>                            
                            <input type="text" name="attcode" id="attcode" class="form-control form-control-sm rounded-0" value="{{ old('attcode') }}" />
                        </div>

                        <div class="col-md-2">
                            <button type="reset" class="btn btn-secondary btn-sm rounded-0" >Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm rounded-0 ms-3" >Submit</button>
                        </div>

                    </div>

                </form>
            </div>

            <hr/>

            <div class="col-md-12">
                <div class="row">

                    <div class="col-md-6 mb-2">
                        <a href="javascript:void(0);" id="bulkdelete-btn" class="btn btn-danger btn-sm rounded-0">Bulk Delete</a>
                    </div>

                    <div class="col-md-6">
                        <form action="{{route('attendances.index')}}" method="GET">
                        
                            <div class="row justify-content-end">

                                <div class="col-md-4 col-sm-8 mb-2">
                                    <div class="form-group">
                                        <select name="statusfilter" id="statusfilter" class="form-select form-select-sm rounded-0">
                                            <option selected disabled>Choose Status</option>
                                            @foreach ($statuses as $status)
                                                <option value="{{$status->id}}" {{request('statusfilter') == $status->id ? 'selected' : ''}}>{{$status->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 col-sm-8 mb-2">
                                    <div class="input-group">
                                        <input type="text" name="namefilter" id="namefilter" class="form-control form-control-sm rounded-0" placeholder="Search..." />
                                        <a href="{{route('attendances.index')}}" id="btn-clear" class="btn btn-secondary btn-sm"><i class="fas fa-sync"></i></a>
                                        <button type="submit" id="search-btn" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
                                    </div>                                    
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <div class="col-md-12">
                <table class="table table-sm table-hover border">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" name="selectalls" id="selectalls" class="form-check-input" />
                            </th>
                            <th>No</th>
                            <th>Student ID</th>
                            <th>Class</th>
                            <th>Att Code</th>                                                                                 
                            <th>By</th>
                            <th>Class Date At</th>
                            <th>Create at</th>
                            <th>Action</th>                                                        
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendances as $idx=>$attendance)
                            <tr id="delete_{{$attendance->id}}">
                                <td>
                                    <input type="checkbox" name="singlechecks" class="form-check-input singlechecks" value="{{$attendance->id}}" />
                                </td>                              
                                <td>{{($attendances->currentPage() - 1) * $attendances->perPage() + $idx + 1}}</td>
                                <td><a href="{{ route('students.show',$attendance->studenturl()) }}">{{$attendance->student($attendance->user_id)}}</a></td>
                                <td><a href="{{ route('posts.show',$attendance->post_id) }}">{{$attendance->post['title']}}</a></td>
                                <td>{{$attendance->attcode}}</td>
                                <td>{{$attendance['user']['name']}}</td>
                                <td>{{$attendance->classdate}}</td>                             
                                <td>{{$attendance->created_at->format('d M Y')}}</td>
                              
                                <td>                                    
                                    <a href="javascript:void(0);" class="text-danger ms-2 delete-btn" data-idx={{$idx}}><i class="fas fa-trash-alt"></i></a>
                                    <form id="formdelete-{{$idx}}" action="{{route('attendances.destroy',$attendance->id)}}" method="POST">
                                        @csrf 
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr> 
                        @endforeach
                    </tbody>
                </table>

                {{$attendances->links('pagination::bootstrap-5')}}
            </div>
        </div>
        
        <!-- End Content Area  -->

@endsection

@section('css')
@endsection

@section('scripts')

    <script type="text/javascript">


        $(document).ready(function(){

          

            // Single Delete 
            $('.delete-btn').click(function(){
                const getidx = $(this).data('idx');
                // console.log(getidx);

                if(confirm(`Are you sure! you want to delete ${getidx}`)){
                    $('#formdelete-'+getidx).submit();
                    return true;
                }else{
                    return false;
                }

            });
            // Single Delete 

            // Bulk Delete 
            $("#bulkdelete-btn").hide();

            $('#selectalls').click(function(){
                $('.singlechecks').prop('checked',$(this).prop('checked'));
                togglebulkdeletebtn();
            });

            $(document).on('change','.singlechecks',function(){
                togglebulkdeletebtn();
            });


            function togglebulkdeletebtn(){
                let selectedcount = $(".singlechecks:checked").length;

                // console.log(selectedcount);

                if(selectedcount > 0){
                    $("#bulkdelete-btn").show();
                }else{
                    $("#bulkdelete-btn").hide();
                }
            }

            $("#bulkdelete-btn").click(function(){

                let getselectedids = [];

                $("input:checkbox[name='singlechecks']:checked").each(function(){
                    getselectedids.push($(this).val());
                });

                // console.log(getselectedids);

                $.ajax({
                    url:"{{route('attendances.bulkdeletes')}}",
                    type:"DELETE",
                    dataType:'json',
                    data:{
                        selectedids:getselectedids,
                        _token:'{{csrf_token()}}'
                    },
                    success:function(response){
                        console.log(response);

                        if(response){
                            // ui remove

                            $.each(getselectedids,function(key,val){
                                $(`#delete_${val}`).remove();
                            });
                        }
                    },
                    error:function(response){
                        console.log("Error : ",response);
                    }
                })

            })


            // Bulk Delete

        });

  

    </script>

@endsection




        

        






