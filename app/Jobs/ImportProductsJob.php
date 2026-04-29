<?php
namespace App\Jobs;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
class ImportProductsJob implements ShouldQueue { use Queueable; public function __construct(public string $path) {} public function handle(): void { /* parse, validate rows, write audit summary */ } }
