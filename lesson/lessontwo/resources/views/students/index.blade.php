@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">

            <div class="col-md-12">
                <a href="{{route('leads.index')}}" class="btn btn-info btn-sm rounded-0 me-2">Lead</a>
                <a href="{{route('students.create')}}" class="btn btn-primary btn-sm rounded-0">Create</a>
            </div>
        
            <hr/>

            <div class="col-md-12">
                <div class="row">

                    <div class="col-md-6 mb-2">
                        <a href="javascript:void(0);" id="bulkdelete-btn" class="btn btn-danger btn-sm rounded-0">Bulk Delete</a>
                    </div>

                    <div class="col-md-6">
                        <form action="{{route('students.index')}}" method="GET">
                        
                            <div class="row justify-content-end">
                                
                                <div class="col-md-4 col-sm-8 mb-2">
                                    <div class="form-group">
                                        <select name="statusfilter" id="statusfilter" class="form-select form-select-sm rounded-0">
                                            <option selected disabled>Choose Status</option>
                                                @foreach ($statuses as $status)
                                                    <option value="{{$status->id}}" {{request('statusfilter') == $status->id ? 'selected' : ""}}>{{$status->name}}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-8 mb-2">
                                    <div class="input-group">
                                        <input type="text" name="namefilter" id="namefilter" class="form-control form-control-sm rounded-0" placeholder="Search..." />
                                        <a href="{{route('students.index')}}" id="btn-clear" class="btn btn-secondary btn-sm"><i class="fas fa-sync"></i></a>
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
                                <input type="checkbox" name="selectalls" id="selectalls" class="form-check-input selectalls" />
                            </th>
                            <th>No</th>
                            <th>Reg Number</th>
                            <th>Name</th>                                                                               
                            <th>Remark</th>
                            <th>Status</th>                            
                            <th>By</th>
                            <th>Create at</th>
                            <th>Update at</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $idx=>$student)
                            <tr id="delete_{{$student->id}}">
                                <td>
                                    <input type="checkbox" name="singlechecks" class="form-check-input singlechecks" value="{{$student->id}}" />
                                </td> 
                                {{-- <td>{{$idx + $students->firstItem()}}</td> Easy way--}}
                                
                                {{-- (1-1) x 5 + 0 + 1 --}}
                                {{-- 0 + 0 + 1 --}}
                                {{-- 1 --}}

                                {{-- (2-1) x 5 + 0 + 1 --}}
                                {{-- 0 + 0 + 1 --}}
                                {{-- 6 --}}

                                <td>{{($students->currentPage() - 1) * $students->perPage() + $idx + 1}}</td>
                                <td><a href="{{route('students.show',$student->id)}}">{{$student->regnumber}}</a></td>      
                                <td>{{$student->firstname}} {{$student->lastname}}</td>                                              
                                <td>{{ Str::limit($student->remark,10)}}</td>                        
                                <td>{{$student['status']['name']}}</td>
                                <td>{{$student['user']['name']}}</td>
                                <td>{{$student->created_at->format('d M Y')}}</td>
                                <td>{{$student->updated_at->format('d M Y')}}</td>
                                <td>
                                    <a href="{{route('students.edit',$student->id)}}" class="text-info"><i class="fas fa-pen"></i></a>
                                    <a href="javascript:void(0);" class="text-danger ms-2 delete-btn" data-idx={{$idx}}><i class="fas fa-trash-alt"></i></a>
                                    <form id="formdelete-{{$idx}}" action="{{route('students.destroy',$student->id)}}" method="POST">
                                        @csrf 
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr> 
                        @endforeach
                    </tbody>
                </table>

                {{-- {{$students->links()}} --}}
                {{-- {{$students->links('pagination::bootstrap-4')}} --}}
                {{$students->links('pagination::bootstrap-5')}}
            </div>
        </div>
        
        <!-- End Content Area  -->

@endsection

@section('css')
@endsection

@section('scripts')
<script type="text/javascript">

        console.log("hi");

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
                console.log(selectedcount);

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
                    url:"{{route('categories.bulkdeletes')}}",
                    type:"DELETE",
                    dataType:"json",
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

            });

            // Bulk Delete


        });

  

</script>
@endsection
        

        






