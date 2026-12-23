@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">
            <div class="col-md-12">
                <form action="{{route('attcodegenerators.store')}}" method="POST">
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
                            <label for="status_id">Status</label>                          
                            <select name="status_id" id="status_id" class="form-select form-select-sm rounded-0" >
                                @foreach($statuses as $status)
                                    <option value="{{$status['id']}}">{{$status['name']}}</option>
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
                        <form action="{{route('attcodegenerators.index')}}" method="GET">
                        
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
                                        <a href="{{route('attcodegenerators.index')}}" id="btn-clear" class="btn btn-secondary btn-sm"><i class="fas fa-sync"></i></a>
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
                            <th>Class</th>
                            <th>Att Code</th>
                            <th>Class Date</th>                          
                            <th>Status</th>
                            <th>By</th>
                            <th>Create at</th>                            
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attcodegenerators as $idx=>$attcodegenerator)
                            <tr id="delete_{{$attcodegenerator->id}}">
                                <td>
                                    <input type="checkbox" name="singlechecks" class="form-check-input singlechecks" value="{{$attcodegenerator->id}}" />
                                </td>                              
                                <td>{{($attcodegenerators->currentPage() - 1) * $attcodegenerators->perPage() + $idx + 1}}</td>
                                <td>{{$attcodegenerator->post['title']}}</td>
                                <td>{{$attcodegenerator->attcode}}</td>
                                <td>{{$attcodegenerator->classdate}}</td>                             
                                <td>{{$attcodegenerator->status->name}}</td>                             
                                {{-- <td>
                                    <div class="form-check form-switch">
                                        <input type="checkbox" class="form-check-input change-btn" {{ attcodegenerator->status_id === 3 ? 'checked' : '' }} data-id="{{ $attcodegenerator->id }}">
                                    </div>
                                </td> --}}
                                <td>{{$attcodegenerator['user']['name']}}</td>
                                <td>{{$attcodegenerator->created_at->format('d M Y')}}</td>
                              
                                <td>
                                    
                                    <a href="javascript:void(0);" class="text-danger ms-2 delete-btn" data-idx={{$idx}}><i class="fas fa-trash-alt"></i></a>
                                    <form id="formdelete-{{$idx}}" action="{{route('attcodegenerators.destroy',$attcodegenerator->id)}}" method="POST">
                                        @csrf 
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr> 
                        @endforeach
                    </tbody>
                </table>

                {{$attcodegenerators->links('pagination::bootstrap-5')}}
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
                    url:"{{route('attcodegenerators.bulkdeletes')}}",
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




        

        






