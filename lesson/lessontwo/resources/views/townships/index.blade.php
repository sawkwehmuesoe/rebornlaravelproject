@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">
            <div class="col-md-12">
                <form action="{{route('townships.store')}}" method="POST">
                    {{ csrf_field() }}
                    
                    <div class="row align-items-end">

                        <div class="col-md-2 form-group">
                            <label for="country_id">Country</label>                                   
                            <select name="country_id" id="country_id" class="form-select form-select-sm rounded-0 country_id" >
                                <option selected disabled>Choose Country</option>
                                    @foreach($countries as $id=>$name)
                                        <option value="{{$id}}">{{$name}}</option>
                                    @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 form-group">
                            <label for="region_id">Region</label>                                   
                            <select name="region_id" id="region_id" class="form-select form-select-sm rounded-0 region_id" >
                                <option selected disabled>Choose a region</option>
                                
                            </select>
                        </div>

                        <div class="col-md-2 form-group">
                            <label for="city_id">City</label>                                   
                            <select name="city_id" id="city_id" class="form-select form-select-sm rounded-0 city_id" >
                                <option selected disabled>Choose a city</option>
                                   
                            </select>
                        </div>
                        
                        <div class="col-md-2 form-group">
                            <label for="name">Township Name <span class="text-danger">*</span></label>                            
                            <input type="text" name="name" id="name" class="form-control form-control-sm rounded-0" placeholder="Enter Township Name" />
                        </div>

                        <div class="col-md-2 form-group">
                            <label for="status_id">Status</label>                          
                            <select name="status_id" id="status_id" class="form-select form-select-sm rounded-0" >
                                @foreach($statuses as $status)
                                    <option value="{{$status['id']}}">{{$status['name']}}</option>
                                @endforeach
                            </select>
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
                        <form action="{{route('townships.index')}}" method="GET">
                        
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
                                        <a href="{{route('townships.index')}}" id="btn-clear" class="btn btn-secondary btn-sm"><i class="fas fa-sync"></i></a>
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
                            <th>Name</th>
                            <th>Country</th>
                            <th>Region</th>
                            <th>City</th>
                            <th>Status</th>
                            <th>By</th>
                            <th>Create at</th>
                            <th>Update at</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($townships as $idx=>$township)
                            <tr id="delete_{{$township->id}}">
                                <td>
                                    <input type="checkbox" name="singlechecks" class="form-check-input singlechecks" value="{{$township->id}}" />
                                </td>                              
                                <td>{{($townships->currentPage() - 1) * $townships->perPage() + $idx + 1}}</td>
                                <td>{{$township->name}}</td>
                                <td>{{$township->country->name}}</td>
                                <td>{{$township->region->name}}</td>
                                <td>{{$township->city->name}}</td>
                                <td>{{$township->status->name}}</td>
                                <td>{{$township['user']['name']}}</td>
                                <td>{{$township->created_at->format('d M Y')}}</td>
                                <td>{{$township->updated_at->format('d M Y')}}</td>
                                <td>
                                    <a href="javascript:void(0);" class="text-info"><i class="fas fa-pen"></i></a>
                                    <a href="javascript:void(0);" class="text-danger ms-2 delete-btn" data-idx={{$idx}}><i class="fas fa-trash-alt"></i></a>
                                    <form id="formdelete-{{$idx}}" action="{{route('townships.destroy',$township->id)}}" method="POST">
                                        @csrf 
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr> 
                        @endforeach
                    </tbody>
                </table>

                {{$townships->links('pagination::bootstrap-5')}}
            </div>
        </div>
        
        <!-- End Content Area  -->

@endsection

@section('css')
@endsection

@section('scripts')

    <script type="text/javascript">


        $(document).ready(function(){

            // Start Dynamic Select Option 

            $(document).on('change','.country_id',function(){

                const getcountryid = $(this).val();
                // console.log(getcountryid);

                let opforregion = "";
                let opforcity = "";

                $.ajax({
                    url:`/api/filter/regions/${getcountryid}`,
                    type:"GET",
                    dataType:'json',
                    success:function(response){
                        console.log(response); 
                        console.log(response.data); 

                        $('.region_id').empty();
                        $('.city_id').empty();

                        opforregion += `<option selected disabled>Choose a region</option>`;
                        opforcity += `<option selected disabled>Choose a city</option>`;

                        for(let x = 0; x < response.data.length;x++){
                            opforregion += `<option value="${response.data[x].id}">${response.data[x].name}</option>`
                        }

                        $('.region_id').append(opforregion);
                        $('.city_id').append(opforcity);
                    },
                    error:function(response){
                        console.log("Error : ", response);
                    }
                })

            })

            $(document).on('change','.region_id',function(){

                const getregionid = $(this).val();
                console.log("here region id" ,getregionid);

                let opforcity = "";

                $.ajax({
                    url:`/api/filter/cities/${getregionid}`,
                    type:"GET",
                    dataType:'json',
                    success:function(response){
                        console.log(response); 
                        console.log(response.data); 
                        
                        $('.city_id').empty();

                        opforcity += `<option selected disabled>Choose a city</option>`;

                        for(let y = 0; y < response.data.length;y++){
                            opforcity += `<option value="${response.data[y].id}">${response.data[y].name}</option>`
                        }

                        $('.city_id').append(opforcity);
                    },
                    error:function(response){
                        console.log("Error : ", response);
                    }
                })

            })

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
                    url:"{{route('townships.bulkdeletes')}}",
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




        

        






