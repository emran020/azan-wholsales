<?php

use App\Constants\ActionType;
use App\Constants\HistoryLogReference;
use App\Constants\TransferStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reference_id');
            $table->enum('reference_type', HistoryLogReference::values());
            $table->enum('action', TransferStatus::values());
            $table->string('sku');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('old_quantity');
            $table->integer('change_quantity');
            $table->integer('current_quantity');
            $table->integer('cost_price')->default(0);
            $table->integer('old_cost_price')->nullable();
            $table->integer('total_cost')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stock_histories');
    }
}
