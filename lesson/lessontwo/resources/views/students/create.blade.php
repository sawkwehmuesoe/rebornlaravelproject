@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">
            <div class="col-md-12">
                <form action="{{route('students.store')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">

                            <div class="row">

                                <div class="col-md-3 form-group mb-3">
                                    <label for="firstname">First Name <span class="text-danger">*</span></label>                                   
                                    <input type="text" name="firstname" id="firstname" class="form-control form-control-sm rounded-0" placeholder="Enter First Name" value="{{old('firstname')}}" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="lastname">Last Name <span class="text-danger">*</span></label>                                   
                                    <input type="text" name="lastname" id="lastname" class="form-control form-control-sm rounded-0" placeholder="Enter Last Name" value="{{old('lastname')}}" />
                                </div>

                                <div id="multiphone" class="col-md-3 form-group mb-3 createpage">
                                    <label for="phone">Phone <span class="text-danger">*</span></label>
                                    <div class="input-group phonelimit">
                                        <input type="text" name="phone[]" id="phone" class="form-control form-control-sm rounded-0 phone" placeholder="Enter Mobile Number" value="{{old('phone')}}" />
                                        <span id="addphone" class="input-group-text" style="font-size:10px;cursor:pointer"><i class="fas fa-plus-circle"></i></span>
                                    </div>                                   
                                </div>

                                <div class="col-md-12 form-group mb-3">
                                    <label for="remark">Remark <span class="text-danger">*</span></label>                                                                    
                                    <textarea name="remark" id="remark" class="form-control form-control-sm rounded-0" rows="5" placeholder="Enter Remark">{{old('remark')}}</textarea>
                                </div>  

                                <div class="col-md-12 d-flex justify-content-end">                            
                                    <a href="{{route('students.index')}}" class="btn btn-secondary btn-sm rounded-0">Cancel</a>
                                    <button type="submit" class="btn btn-primary btn-sm rounded-0 ms-3" >Submit</button>
                                </div>

                            </div>

                    </div>

                </form>
            </div>

            <hr/>

        </div>
        
        <!-- End Content Area  -->

@endsection

@section('css')
    <link href="{{asset('assets/libs/select2/select2-develop/dist/css/select2.min.css')}}" rel="stylesheet" type="text/css" />

    <style type="text/css">
       
    </style>
@endsection

@section('scripts')
<script src="{{asset('assets/libs/select2/select2-develop/dist/js/select2.min.js')}}" type="text/javascript"></script>

<script type="text/javascript">

        $(document).ready(function(){

            // Start Add or Remove Phone ( for createpage / editpage )

            // Note :: do not forget to put multiphone , createpage  or editpage , phone

            $(document).on('click','#addphone',function(){
                addnewinput();
            });

            function addnewinput(){
                const maxnumber = 3;
                let getphonelimit = $('.phonelimit').length;

                let newinput;

                if(getphonelimit < maxnumber){
                    if($('#multiphone').hasClass('createpage')){
                        newinput = `
                                    <div class="input-group phonelimit">
                                        <input type="text" name="phone[]" id="phone" class="form-control form-control-sm rounded-0 phone" placeholder="Enter Mobile Number" value="{{old('phone')}}" />
                                        <span class="input-group-text removephone" style="font-size:10px;cursor:pointer;color:red"><i class="fas fa-minus-circle"></i></span>
                                    </div>
                                `;
                        $("#multiphone").append(newinput);
                    }else if($('#multiphone').hasClass('editpage')){
                        newinput = `
                                    <div class="input-group phonelimit">
                                        <input type="text" name="newphone[]" id="newphone" class="form-control form-control-sm rounded-0 phone" placeholder="Enter Mobile Number" value="{{old('newphone')}}" />
                                        <span class="input-group-text removephone" style="font-size:10px;cursor:pointer;color:red;"><i class="fas fa-minus-circle"></i></span>
                                    </div>
                                `;
                        $("#multiphone").append(newinput);
                    }
                }
            }

            // remove ui for new input 

            $(document).on('click','.removephone',function(){
                $(this).parent().remove();
            })

            // End Add or Remove Phone ( for createpage / editpage )

            // End Multi Profile Preview 
            $("#content").summernote({
                placeholder:'Say Somethings...',
                height:120,
                toolbar:[                    
                    ['font',['bold','underline','clear']],
                    ['color',['color']],
                    ['para',['ul','ol','paragraph']],
                    ['insert',['link']]
                ]
            });
            // End Multi Profile Preview

        });

</script>
@endsection
        

        






