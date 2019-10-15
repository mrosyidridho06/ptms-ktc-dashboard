(function(){
    var switchChart = function(params, data = null){
        var ctx = document.getElementById('myChart');
        var data = data ? data : window.chart.data
        var type = params.type ? params.type : window.chart.config.type
        var options = window.chart.options
        var config = Object.assign(params, {data: data, options: options, type: type})

        window.chart.destroy()
        window.chart  = new Chart(ctx, config);
    }
    
    var refreshChart = function(){
        var ctx = document.getElementById('myChart');
        var data = data ? data : window.chart.data
        var type = window.chart.config.type
        var options = window.chart.options
        var config = Object.assign(params, {options: options, type: type})

        window.chart.destroy()
        window.chart  = new Chart(ctx, config);
    }
    
    var makeChart = function(){
        var btnSwitch = $('.btn__switch-chart')
        
        btnSwitch.on('click', function(){
            var btnSwitch = $('.btn__switch-chart');
            btnSwitch.removeClass('btn-primary').addClass('btn-default')
            $(this).removeClass('btn-default').addClass('btn-primary')
            switchChart({type: $(this).data('type')})
        })

        var labels = _currentData.map(a => moment(a.date_in_disposal).format('DD MMM'))
        var value_ritasi = _currentData.map(a => a.ritasi)
        console.log("TCL: makeChart -> value_ritasi", value_ritasi)
        var value_loaded = _currentData.map(a => a.loaded)
        var ctx = document.getElementById('myChart');
        var data = {
            labels: labels,
            datasets: [
                {
                    label: '# Ritasi',
                    data: value_ritasi,
                    borderWidth: 1,
                    backgroundColor: 'rgba(52,144,220,0.9)',
                },
                {
                    label: '# Produksi',
                    data: value_loaded,
                    borderWidth: 1,
                    hidden: true,
                    backgroundColor: 'rgba(151,220,52,0.9)'
                },
            ]
        }

        var options = {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
        if(window.chart !== undefined){
            window.chart.destroy()
        }

        window.chart = new Chart(ctx, {
            type: 'line',
            data: data,
            options: options
        });
    }
    
    var getChart = function(id){
        var params = getFilters(true)
        
        axios.get('/haul-monitor/_aggr?' + params).then(response => {
            var el_ritasi = $('#aggr_total_ritasi');
            var el_loaded = $('#aggr_total_loaded');
            
            console.log("TCL: init -> response", response)
            const {aggr, data} = response.data
            el_ritasi.html(aggr.ritasi)
            el_loaded.html(aggr.loaded)
            window._currentData = data
            makeChart()
        })
    }

    var getFilters = function(toParams){
        var filters = {
            disposal: $('#filterDisposal').val(),
            periode: [
                $('#filterPeriode').data('daterangepicker').startDate.format('YYYY-MM-DD'),
                $('#filterPeriode').data('daterangepicker').endDate.format('YYYY-MM-DD'),
            ],
            shift: $('#filterShift').val(),
            unit: $('#filterUnit').val()
        }

        if(toParams){
            return Object.keys(filters).map(function(index){
                var value = filters[index]
                if(typeof value == "object"){
                    value = JSON.stringify(value)
                }
                return index + '=' + value
            }).join('&');
        }

        return filters;
    }

    function init(){
        $('input[name="periode"]').daterangepicker({
            opens: 'left',
            startDate: moment().subtract(6,"day"),
        }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
          });

        getChart()
        
        var filters = [
            '#filterDisposal',
            '#filterUnit',
            '#filterShift',
            '#filterPeriode'
        ]

        $.ajax({
            url: '/unit-houler/_hasmonitors',
            success: function(response){
            console.log("TCL: init -> responsde", response)
                var _el = $('#filterUnit')
                var options = response.map(function(houler){
                    return '<option>' + houler.id + '</option>'
                }).join('')
                _el.html('<option value=""></option>' + options)
            }
        })

        filters.map(function(_filter){
            if(_filter !== '#filterPeriode'){
                $(_filter).select2({
                    width: '100%',
                    minimumInputLength: -1,
                    placeholder: 'Semua',
                    allowClear: true,
                })
            }
            
            $(_filter).on('change', function(){
                getChart()
            })
        })

        
        $('input[name=chart_type_data]').on('change', function(){
            switchChart({type_data: $(this).val()})
        })

        $('#refresh_chart').click(function(){
            getChart()
        })
        // $('#table__laporan').dataTable()
        $('#periode_value').html($('#filterPeriode').val())
    }
    $(document).ready(init);
})()