@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">

            <div class="col-md-12">
                <a href="{{route('leads.create')}}" class="btn btn-primary btn-sm rounded-0">Create</a>
            </div>
        
            <hr/>

            <div class="col-md-12">
                <div class="row">

                    <div class="col-md-6 mb-2">
                        <a href="javascript:void(0);" id="bulkdelete-btn" class="btn btn-danger btn-sm rounded-0">Bulk Delete</a>
                    </div>

                    <div class="col-md-6">
                        <form action="{{route('leads.index')}}" method="GET">
                        
                            <div class="row justify-content-end">
                                
                                <div class="col-md-4 col-sm-8 mb-2">
                                    <div class="form-group">
                                        <select name="statusfilter" id="statusfilter" class="form-select form-select-sm rounded-0">
                                            <option selected disabled>Choose Status</option>
                                            
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-8 mb-2">
                                    <div class="input-group">
                                        <input type="text" name="namefilter" id="namefilter" class="form-control form-control-sm rounded-0" placeholder="Search..." />
                                        <a href="{{route('leads.index')}}" id="btn-clear" class="btn btn-secondary btn-sm"><i class="fas fa-sync"></i></a>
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
                            <th>Title</th>
                            <th>Content</th>                                                                               
                            <th>Post ID</th>
                            <th>Status</th>                            
                            <th>By</th>
                            <th>Create at</th>
                            <th>Update at</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $idx=>$lead)
                            <tr id="delete_{{$lead->id}}">
                                <td>
                                    <input type="checkbox" name="singlechecks" class="form-check-input singlechecks" value="{{$lead->id}}" />
                                </td> 
                                {{-- <td>{{$idx + $leads->firstItem()}}</td> Easy way--}}
                                
                                {{-- (1-1) x 5 + 0 + 1 --}}
                                {{-- 0 + 0 + 1 --}}
                                {{-- 1 --}}

                                {{-- (2-1) x 5 + 0 + 1 --}}
                                {{-- 0 + 0 + 1 --}}
                                {{-- 6 --}}

                                <td>{{($leads->currentPage() - 1) * $leads->perPage() + $idx + 1}}</td>
                                <td><a href="{{route('leads.show',$lead->id)}}">{{Str::limit($lead->title,30)}}</a></td>                        
                                
                                {{-- <td>{{ Str::limit($lead->content,20) }}</td> --}}
                                {{-- <td>{!! Str::limit($lead->content,20) !!}</td> --}}
                                <td>{{ Str::limit(strip_tags($lead->content), 20) }}</td>

                                <td>
                                    @php
                                        $postids = json_decode($lead->post_id,true);
                                        $postnames = collect($postids)->map(function($id) use ($posts){
                                            return $posts[$id] ?? 'Unknow';
                                        });
                                    @endphp

                                    {{$postnames->join(", ")}}
                                </td>
                                <td>{{$lead['status']['name']}}</td>
                                <td>{{$lead['user']['name']}}</td>
                                <td>{{$lead->created_at->format('d M Y')}}</td>
                                <td>{{$lead->updated_at->format('d M Y')}}</td>
                                <td>
                                    <a href="{{route('leads.edit',$lead->id)}}" class="text-info"><i class="fas fa-pen"></i></a>
                                    <a href="javascript:void(0);" class="text-danger ms-2 delete-btn" data-idx={{$idx}}><i class="fas fa-trash-alt"></i></a>
                                    <form id="formdelete-{{$idx}}" action="{{route('leads.destroy',$lead->id)}}" method="POST">
                                        @csrf 
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr> 
                        @endforeach
                    </tbody>
                </table>

                {{-- {{$leads->links()}} --}}
                {{-- {{$leads->links('pagination::bootstrap-4')}} --}}
                {{-- {{$leads->links('pagination::bootstrap-5')}} --}}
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


        });

  

</script>
@endsection
        

        






