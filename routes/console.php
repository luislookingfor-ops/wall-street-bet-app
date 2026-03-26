<?php

use Illuminate\Support\Facades\Schedule;

// Fetch new match data every 15 minutes
Schedule::command('football:fetch-matches')->everyFifteenMinutes();

// Run predictions every hour
Schedule::command('football:predict')->hourly();
