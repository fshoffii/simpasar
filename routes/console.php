<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('simpasar:kedaluwarsa')->dailyAt('00:10');
