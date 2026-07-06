<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('flights:sync')->everyMinute();