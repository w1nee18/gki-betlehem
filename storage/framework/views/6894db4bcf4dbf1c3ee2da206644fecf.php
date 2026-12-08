<?php $__env->startSection('title', 'Laporan Kebaktian'); ?>

<?php $__env->startPush('styles'); ?>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/airbnb.css">
    <style>
        /* ── Customizing the open-source Airbnb theme to be tight, compact, and super professional ── */
        .flatpickr-calendar {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            border-radius: 10px !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
            border: 1px solid #e2e8f0 !important;
            background: #ffffff !important;
            width: 256px !important; /* Extremely tight and compact */
            padding: 6px 4px !important;
        }

        /* Adjust internal grid containers to fit perfectly within the 256px layout */
        .flatpickr-innerContainer,
        .flatpickr-days,
        .dayContainer {
            width: 246px !important;
            min-width: 246px !important;
            max-width: 246px !important;
        }

        /* Compact Header (Month/Year Title) */
        .flatpickr-months {
            padding: 2px 0 6px !important;
            border-bottom: 1px solid #f1f5f9 !important;
            display: flex !important;
            align-items: center !important;
            position: relative !important;
        }
        .flatpickr-month {
            height: 28px !important;
            background: transparent !important;
        }
        .flatpickr-current-month {
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 2px !important;
            padding: 0 !important;
            height: 28px !important;
        }
        
        /* Premium Custom Dropdown Select for Months */
        .flatpickr-current-month .flatpickr-monthDropdown-months {
            font-weight: 600 !important;
            color: #1e293b !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 12px !important;
            padding: 2px 18px 2px 6px !important;
            background-color: #f8fafc !important;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>") !important;
            background-repeat: no-repeat !important;
            background-position: right 6px center !important;
            border: 1px solid #e2e8f0 !important;
            cursor: pointer !important;
            border-radius: 6px !important;
            outline: none !important;
            transition: all 0.15s ease !important;
            height: 24px !important;
            line-height: 20px !important;
            margin: 0 !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            box-sizing: border-box !important;
        }
        .flatpickr-current-month .flatpickr-monthDropdown-months:hover {
            background-color: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
        }
        /* Style dropdown option list */
        .flatpickr-current-month .flatpickr-monthDropdown-months option {
            background-color: #ffffff !important;
            color: #334155 !important;
            font-size: 12px !important;
            font-family: 'Inter', sans-serif !important;
            padding: 4px !important;
        }

        /* Compact Year Input Selector with Custom Styled Arrows */
        .flatpickr-current-month .numInputWrapper {
            width: 58px !important;
            display: inline-block !important;
            position: relative !important;
            box-sizing: border-box !important;
        }
        /* Custom premium year spinner arrows inside the input box */
        .flatpickr-current-month .numInputWrapper span {
            display: block !important;
            position: absolute !important;
            right: 0 !important;
            width: 15px !important;
            height: 50% !important;
            line-height: 1 !important;
            box-sizing: border-box !important;
            background: #f8fafc !important;
            border-left: 1px solid #e2e8f0 !important;
            cursor: pointer !important;
            opacity: 0.7 !important;
            transition: all 0.15s ease !important;
        }
        .flatpickr-current-month .numInputWrapper span:hover {
            opacity: 1 !important;
            background-color: #f1f5f9 !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowUp {
            top: 0 !important;
            border-bottom: 1px solid #e2e8f0 !important;
            border-radius: 0 6px 0 0 !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowDown {
            bottom: 0 !important;
            border-radius: 0 0 6px 0 !important;
        }
        /* Tiny styled arrowheads (triangles) inside the navigation buttons */
        .flatpickr-current-month .numInputWrapper span.arrowUp:after {
            border-left: 3px solid transparent !important;
            border-right: 3px solid transparent !important;
            border-bottom: 3.5px solid #64748b !important;
            top: 3.5px !important;
            left: 4px !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowDown:after {
            border-left: 3px solid transparent !important;
            border-right: 3px solid transparent !important;
            border-top: 3.5px solid #64748b !important;
            top: 4px !important;
            left: 4px !important;
        }

        .flatpickr-current-month input.cur-year {
            font-weight: 600 !important;
            color: #1e293b !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 12px !important;
            padding: 2px 17px 2px 6px !important; /* Elegant right padding to clear custom stacked arrows */
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 6px !important;
            outline: none !important;
            height: 24px !important;
            box-sizing: border-box !important;
            transition: all 0.15s ease !important;
            text-align: center !important;
            margin: 0 !important;
        }
        .flatpickr-current-month input.cur-year:hover,
        .flatpickr-current-month input.cur-year:focus {
            background-color: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
        }
        
        /* Navigation arrows: compact, simple, and neat */
        .flatpickr-prev-month, .flatpickr-next-month {
            padding: 2px 4px !important;
            height: 24px !important;
            width: 24px !important;
            border-radius: 4px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            top: 4px !important;
            transition: background 0.15s !important;
        }
        .flatpickr-prev-month:hover, .flatpickr-next-month:hover {
            background: #f1f5f9 !important;
        }
        .flatpickr-prev-month svg, .flatpickr-next-month svg {
            width: 10px !important;
            height: 10px !important;
            fill: #64748b !important;
        }

        /* Compact Weekday Label Row */
        .flatpickr-weekdays {
            padding: 4px 0 !important;
            height: 24px !important;
            border: none !important;
            background: #ffffff !important;
        }
        .flatpickr-weekday {
            font-weight: 600 !important;
            font-size: 10px !important;
            color: #94a3b8 !important;
            text-transform: uppercase !important;
            max-width: 35px !important;
            background: transparent !important;
        }

        /* Compact Days Cells */
        .flatpickr-day {
            font-size: 11.5px !important;
            font-weight: 500 !important;
            color: #334155 !important;
            max-width: 32px !important;
            height: 32px !important;
            line-height: 32px !important;
            margin: 1px auto !important;
            border-radius: 50% !important; /* Bulatan sempurna */
            transition: all 0.15s ease !important;
            border: 1px solid transparent !important;
        }

        /* Day selection: Override Airbnb primary red with clean professional charcoal slate */
        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange,
        .flatpickr-day.selected.inRange,
        .flatpickr-day.startRange.inRange,
        .flatpickr-day.endRange.inRange,
        .flatpickr-day.selected:focus,
        .flatpickr-day.startRange:focus,
        .flatpickr-day.endRange:focus,
        .flatpickr-day.selected:hover,
        .flatpickr-day.startRange:hover,
        .flatpickr-day.endRange:hover,
        .flatpickr-day.selected.prevMonthDay,
        .flatpickr-day.startRange.prevMonthDay,
        .flatpickr-day.endRange.prevMonthDay,
        .flatpickr-day.selected.nextMonthDay,
        .flatpickr-day.startRange.nextMonthDay,
        .flatpickr-day.endRange.nextMonthDay {
            background: #0f172a !important;
            border-color: #0f172a !important;
            color: #ffffff !important;
            border-radius: 50% !important;
        }

        /* Day selection hovers */
        .flatpickr-day:hover,
        .flatpickr-day.prevMonthDay:hover,
        .flatpickr-day.nextMonthDay:hover,
        .flatpickr-day:focus,
        .flatpickr-day.prevMonthDay:focus,
        .flatpickr-day.nextMonthDay:focus {
            background: #f1f5f9 !important;
            border-color: #f1f5f9 !important;
            color: #0f172a !important;
        }

        /* Today indicator: clean and simple, no distraction */
        .flatpickr-day.today {
            border: 1px solid #cbd5e1 !important;
            background: #f8fafc !important;
            color: #0f172a !important;
            font-weight: 700 !important;
        }
        .flatpickr-day.today:hover,
        .flatpickr-day.today:focus {
            background: #f1f5f9 !important;
            border-color: #0f172a !important;
            color: #0f172a !important;
        }

        /* Disabled days styling */
        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover {
            color: #cbd5e1 !important;
            background: transparent !important;
            border-color: transparent !important;
        }

        /* ── Modern & Sleek Form Control Overrides ── */
        .form-select-custom,
        .search-input-konten {
            display: block !important;
            width: 100% !important;
            height: 38px !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 0.82rem !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            outline: none !important;
            box-sizing: border-box !important;
            transition: all 0.2s ease-in-out !important;
        }
        
        .search-input-konten {
            padding: 0 34px 0 36px !important;
            cursor: pointer !important;
        }
        
        .form-select-custom {
            padding: 0 32px 0 12px !important;
            cursor: pointer !important;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>") !important;
            background-repeat: no-repeat !important;
            background-position: right 12px center !important;
            background-size: 11px !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
        }
        
        .form-select-custom:hover,
        .search-input-konten:hover {
            border-color: #cbd5e1 !important;
            background-color: #f8fafc !important;
        }
        
        .form-select-custom:focus,
        .search-input-konten:focus {
            border-color: #94a3b8 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.12) !important;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    
    <div style="margin-bottom: 24px;">
        <h2 class="page-greeting" style="margin-bottom: 0;">Laporan Kebaktian</h2>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('laporan-kebaktian');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3715665828-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/laporan/kebaktian.blade.php ENDPATH**/ ?>