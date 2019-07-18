<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .m-b-md {
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <button class="btn btn-primary" id="do_scan_tag">Scan Tag</button>
            <button class="btn btn-danger" id="stop_scan_tag" style="display:none">Stop</button>
            <div>
                Status: <span id="scan_status">Tidak Aktif</span>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Tag</th>
                        <th>Nama</th>
                    </tr>
                </thead>
                <tbody  id="scan_result">
                </tbody>
            </table>
        </div>
        <script src="{{asset('/js/socket.io.js')}}"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
        <script>
            var currentData = JSON.parse(localStorage.getItem('data'))
            var scanResult = document.getElementById('scan_result')
            var scanTag = document.getElementById('do_scan_tag')
            var stopScan = document.getElementById('stop_scan_tag')

            if(currentData !== null){
                var html = ""
                for (let index = currentData.length; index >= 0; index--) {
                    html += `
                    <tr>
                        <td>${currentData[index]}</td>
                        <td>-</td>
                    </tr>`   

                }
                scanResult.innerHTML = html    
            }
            var socket = io.connect('http://localhost:5000', {secure: true})
            socket.on('connect', function(s){
                console.log("TCL: socket connected")
            });
            socket.on('update', function(data){
                var scanStatus = document.getElementById('scan_status')
                scanStatus.innerHTML = data.status ? "Aktif" : "Tidak Aktif"
                var collection = JSON.parse(localStorage.getItem('data'))

                if(data.status){
                    scanTag.disabled = true
                    stopScan.style = "display:inline-block"
                }else {
                    scanTag.disabled = false
                    stopScan.style = "display:none"
                }
                
                if(data.msg){
                    if(collection == null){
                        console.log('write')
                        localStorage.setItem('data', JSON.stringify([data.msg]))
                    }else {
                        console.log('write exists')
                        collection.push(data.msg)
                        localStorage.setItem('data', JSON.stringify(collection))

                        var tag = `
                        <tr>
                            <td>${data.msg}</td>
                            <td>-</td>
                        </tr>` 
                        scanResult.insertAdjacentHTML('afterbegin', tag)
                    }
                }
            });

            socket.on('disconnect', function(){
                console.log('disconnect')
            });

            scanTag.addEventListener('click', function(evt){
                console.log('clicked')
                socket.emit('start', {
                    scan: true
                })
            })

            stopScan.addEventListener('click', function(evt){
                console.log('stop')

                socket.emit('stop', {
                    scan: false
                })
            })
        </script>
    </body>
</html>
