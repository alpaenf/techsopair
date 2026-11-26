<?php

namespace Tests\Unit;

use App\Services\RepairReferenceKnowledgeService;
use PHPUnit\Framework\TestCase;

class RepairReferenceKnowledgeTest extends TestCase
{
    public function test_it_returns_empirical_stats_for_known_brands(): void
    {
        $service = new RepairReferenceKnowledgeService();

        $appleStats = $service->getBrandStats('Apple');
        $this->assertNotNull($appleStats);
        $this->assertEquals(1294, $appleStats['total_cases']);
        $this->assertEquals(89.4, $appleStats['success_rate']);

        $samsungStats = $service->getBrandStats('Samsung');
        $this->assertNotNull($samsungStats);
        $this->assertEquals(1097, $samsungStats['total_cases']);
        $this->assertEquals(80.9, $samsungStats['success_rate']);
    }

    public function test_it_generates_insight_string_with_brand_context(): void
    {
        $service = new RepairReferenceKnowledgeService();

        $insight = $service->getInsight('Apple', 'Layar');
        $this->assertStringContainsString('Open Repair Alliance', $insight);
        $this->assertStringContainsString('Apple', $insight);
        $this->assertStringContainsString('89.4%', $insight);

        $fallbackInsight = $service->getInsight('UnknownBrand', 'Layar');
        $this->assertStringContainsString('Open Repair Alliance', $fallbackInsight);
        $this->assertStringContainsString('81%', $fallbackInsight);
    }
}
