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
                    <span>Enter this verification code on your device.</span>
                    <h2>{{ $datas["content"] }}</h2>

                    <b>This one-time code expires in 5 minutes</b>
                    <br/>
                    <span>Don't share it with anyone. We will never call or text you for this code.</span>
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