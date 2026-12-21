
{{-- Method 1  --}}

{{-- <!DOCTYPE html>
<html>
    <head>
        <title>{!! $datas['subject'] !!}</title>
        <style type="text/css">

            body{
                font-size: 12px;
                padding: 0;
                margin: 0;
            }

            .card-body{
                text-indext: 50px;
                text-align: justify;
            }

            .list-unstyled{
                list-style: none;

                padding: 0;
                margin: 0;
            }

        </style>
    </head>
    <body>
        
        <section>
            <b>Dear Student,</b>
        </section>


        <section>
            <div class="card">
                <div class="card-body">
                    <p>{!! $content !!}</p>
                </div>
            </div>
        </section>

        <footer>
            <ul class="list-unstyled">
                <li>Best Regards</li>
                <li>Thank you for using our service ! {{ config('app.name') }}</li>
            </ul>
        </footer>


    </body>
</html> --}}


{{-- Method 2 --}}

<!DOCTYPE html>
<html>
    <head>
        <title>{!! $datas['subject'] !!}</title>
        <style type="text/css">

            body{
                font-size: 12px;
                padding: 0;
                margin: 0;
            }

            .card-body{
                text-indext: 50px;
                text-align: justify;
            }

            .list-unstyled{
                list-style: none;

                padding: 0;
                margin: 0;
            }

        </style>
    </head>
    <body>
        
        <section>
            <b>Dear Student,</b>
        </section>


        <section>
            <div class="card">
                <div class="card-body">
                    <p>{!! $datas["content"] !!}</p>
                </div>
            </div>
        </section>

        <footer>
            <ul class="list-unstyled">
                <li>Best Regards</li>
                <li>Thank you for using our service ! {{ config('app.name') }}</li>
            </ul>
        </footer>


    </body>
</html>