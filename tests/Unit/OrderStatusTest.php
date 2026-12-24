<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    public function test_TC_044_don_cho_xac_nhan_chi_chuyen_duoc_sang_xac_nhan_hoac_huy(): void
    {
        $this->assertTrue(OrderStatus::Pending->canChangeTo(OrderStatus::Confirmed));
        $this->assertTrue(OrderStatus::Pending->canChangeTo(OrderStatus::Cancelled));
        $this->assertFalse(OrderStatus::Pending->canChangeTo(OrderStatus::Shipping));
        $this->assertFalse(OrderStatus::Pending->canChangeTo(OrderStatus::Completed));
    }

    public function test_TC_045_don_da_hoan_thanh_hoac_da_huy_khong_doi_duoc_nua(): void
    {
        $this->assertSame([], OrderStatus::Completed->nextStatuses());
        $this->assertSame([], OrderStatus::Cancelled->nextStatuses());
    }

    public function test_TC_046_khong_duoc_quay_nguoc_trang_thai(): void
    {
        $this->assertFalse(OrderStatus::Shipping->canChangeTo(OrderStatus::Confirmed));
        $this->assertFalse(OrderStatus::Confirmed->canChangeTo(OrderStatus::Pending));
    }
}
