var oTable = '',
r_u_sure = "Are you sure?";
(function ($) {
"use strict";
$.fn.select2.locales['sma'] = {
    formatMatches: function (matches) {
        if (matches === 1) {
            return "One result is available, press enter to select it.";
        }
        return matches + "results are available, use up and down arrow keys to navigate.";
    },
    formatNoMatches: function () {
        return "No matches found";
    },
    formatInputTooShort: function (input, min) {
        var n = min - input.length;
        return "Please type " + n + " or more characters";
    },
    formatInputTooLong: function (input, max) {
        var n = input.length - max;
        if (n == 1) {
            return "Please delete " + n + " character";
        } else {
            return "Please delete " + n + " characters";
        }
    },
    formatSelectionTooBig: function (n) {
        if (n == 1) {
            return "You can only select " + n + " item";
        } else {
            return "You can only select " + n + " items";
        }
    },
    formatLoadMore: function (pageNumber) {
        return "Loading more results...";
    },
    formatSearching: function () {
        return "Searching...";
    },
    formatAjaxError: function () {
        return "Ajax request failed";
    },
};
$.extend($.fn.select2.defaults, $.fn.select2.locales['sma']);
})(jQuery);
$.extend(true, $.fn.dataTable.defaults, {
"oLanguage": {
    "sEmptyTable": "No data available in table",
    "sInfo": "Showing START to END of TOTAL entries",
    "sInfoEmpty": "Showing 0 to 0 of 0 entries",
    "sInfoFiltered": "(filtered from MAX total entries)",
    "sInfoPostFix": "",
    "sInfoThousands": ",",
    "sLengthMenu": "Show MENU ",
    "sLoadingRecords": "Loading...",
    "sProcessing": "Processing...",
    "sSearch": "Search",
    "sZeroRecords": "No matching records found",
    "oAria": {
        "sSortAscending": ": activate to sort column ascending",
        "sSortDescending": ": activate to sort column descending"
    },
    "oPaginate": {
        "sFirst": "<< First",
        "sLast": "Last >>",
        "sNext": "Next >",
        "sPrevious": "< Previous"
    }
}
});
$.fn.datetimepicker.dates['sma'] = {
"days": ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
"daysShort": ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
"daysMin": ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa", "Su"],
"months": ["January", "February", "March", "April", "May", "June", "July", "August", "September",
    "October", "November", "December"
],
"monthsShort": ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
"today": "Today",
"suffix": [],
"meridiem": []
};
$(window).load(function () {
$('.mm_welcome').addClass('active');
$('.mm_welcome').find("ul").first().slideToggle();
$('#welcome_index').addClass('active');
$('.mm_welcome a .chevron').removeClass("closed").addClass("opened");
});
// $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';