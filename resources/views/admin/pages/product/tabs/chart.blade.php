<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o nb"></i>Chart - {{ $data['product']->name }}</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-md-12">
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-sm-6">
                        <div class="box" style="border-top: 1px solid #dbdee0;">
                            <div class="box-header">
                                <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i>Sold (Last 12 Months)</h2>
                            </div>
                            <div class="box-content">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="soldchart" style="width: 100%; height: 450px;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="box" style="border-top: 1px solid #dbdee0;">
                            <div class="box-header">
                                <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i>Purchased (Last 12 Months)</h2>
                            </div>
                            <div class="box-content">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="purchasedchart" style="width: 100%; height: 450px;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
(function() {
    if (typeof Highcharts === 'undefined') {
        console.error('Highcharts library not loaded.');
        return;
    }

    Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function(color) {
        return {
            radialGradient: {
                cx: 0.5,
                cy: 0.3,
                r: 0.7
            },
            stops: [
                [0, color],
                [1, Highcharts.Color(color).brighten(-0.3).get("rgb")],
            ],
        };
    });

    var categories = @json($data['chart']['categories']);
    var soldQty = @json($data['chart']['sold_qty']);
    var soldAmount = @json($data['chart']['sold_amount']);
    var purchasedQty = @json($data['chart']['purchased_qty']);
    var purchasedAmount = @json($data['chart']['purchased_amount']);

    var sold_chart = new Highcharts.Chart({
        chart: {
            renderTo: "soldchart",
            type: "line"
        },
        credits: {
            enabled: false
        },
        title: {
            text: ""
        },
        xAxis: {
            categories: categories
        },
        yAxis: {
            min: 0,
            title: ""
        },
        legend: {
            enabled: false
        },
        tooltip: {
            shared: true,
            followPointer: true,
            formatter: function() {
                var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;min-width:150px;"><h2 style="margin-top:0;">' +
                    this.x +
                    '</h2><table class="table table-striped" style="margin-bottom:0;">';
                $.each(this.points, function() {
                    if (this.series.name == "Amount") {
                        s += '<tr><td style="color:' + this.series.color + ';padding:0">' +
                            this.series.name + ': </td><td style="color:' + this.series.color + ';padding:0;text-align:right;"> <b>' +
                            (typeof currencyFormat === 'function' ? currencyFormat(this.y) : this.y) +
                            "</b></td></tr>";
                    } else {
                        s += '<tr><td style="color:' + this.series.color + ';padding:0">' +
                            this.series.name + ': </td><td style="color:' + this.series.color + ';padding:0;text-align:right;"> <b>' +
                            (typeof formatQuantity === 'function' ? formatQuantity(this.y) : this.y) +
                            "</b></td></tr>";
                    }
                });
                s += "</table></div>";
                return s;
            },
            useHTML: true,
            borderWidth: 0,
            shadow: false,
            style: {
                fontSize: "14px",
                padding: "0",
                color: "#000000"
            }
        },
        series: [
            {
                type: "spline",
                name: "Sold",
                data: soldQty
            },
            {
                type: "spline",
                name: "Amount",
                data: soldAmount
            }
        ]
    });

    var purchased_chart = new Highcharts.Chart({
        chart: {
            renderTo: "purchasedchart",
            type: "line"
        },
        credits: {
            enabled: false
        },
        title: {
            text: ""
        },
        xAxis: {
            categories: categories
        },
        yAxis: {
            min: 0,
            title: ""
        },
        legend: {
            enabled: false
        },
        tooltip: {
            shared: true,
            followPointer: true,
            formatter: function() {
                var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;min-width:150px;"><h2 style="margin-top:0;">' +
                    this.x +
                    '</h2><table class="table table-striped" style="margin-bottom:0;">';
                $.each(this.points, function() {
                    if (this.series.name == "Amount") {
                        s += '<tr><td style="color:' + this.series.color + ';padding:0">' +
                            this.series.name + ': </td><td style="color:' + this.series.color + ';padding:0;text-align:right;"> <b>' +
                            (typeof currencyFormat === 'function' ? currencyFormat(this.y) : this.y) +
                            "</b></td></tr>";
                    } else {
                        s += '<tr><td style="color:' + this.series.color + ';padding:0">' +
                            this.series.name + ': </td><td style="color:' + this.series.color + ';padding:0;text-align:right;"> <b>' +
                            (typeof formatQuantity === 'function' ? formatQuantity(this.y) : this.y) +
                            "</b></td></tr>";
                    }
                });
                s += "</table></div>";
                return s;
            },
            useHTML: true,
            borderWidth: 0,
            shadow: false,
            style: {
                fontSize: "14px",
                padding: "0",
                color: "#000000"
            }
        },
        series: [
            {
                type: "spline",
                name: "Purchased",
                data: purchasedQty
            },
            {
                type: "spline",
                name: "Amount",
                data: purchasedAmount
            }
        ]
    });

    function reflowCharts() {
        if (sold_chart) {
            sold_chart.reflow();
        }
        if (purchased_chart) {
            purchased_chart.reflow();
        }
    }

    setTimeout(reflowCharts, 150);
    $(window).on('resize', reflowCharts);
})();
</script>

