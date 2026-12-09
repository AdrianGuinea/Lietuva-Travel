<?php
/**
 * New extra edge-case checks for Lietuva Travel, 12/05/2026 :).
 * Copy this file into the project's src/ folder and run:
 *     php LietuvaTravel_dec05_extra_checks.php
 *
 * These tests describe desirable invariants rather than all of the current
 * project's original requirements. Some intentionally fail on the submitted
 * revision to demonstrate remaining edge cases.
 */
declare(strict_types=1);
require_once __DIR__ . '/CategoryTheory.php';

$results = [];
function testCase(string $name, callable $check): void {
    global $results;
    try {
        [$ok, $details] = $check();
    } catch (Throwable $ex) {
        $ok = false;
        $details = get_class($ex) . ': ' . $ex->getMessage();
    }
    $results[] = [$name, $ok, $details];
}

// 1. Financial input should either be finite or rejected at construction.
testCase('Reject non-finite monetary amount', function (): array {
    try {
        $m = new TripMetrics(INF, 0, 0);
        return [false, 'TripMetrics(INF) accepted as ' . $m->costCents . ' cents'];
    } catch (InvalidArgumentException|ValueError $ex) {
        return [true, 'Rejected: ' . $ex->getMessage()];
    }
});

// 2. Aggregation cannot silently turn two positive prices into a negative price.
testCase('No monetary overflow in append', function (): array {
    $a = new TripMetrics(5.0e16, 0, 0);
    try {
        $sum = $a->append($a);
        return [$sum->costCents > 0 && $sum->costEur >= $a->costEur,
            'positive operand: ' . $a->costCents . ' cents, result: ' . $sum->costCents . ' cents'];
    } catch (InvalidArgumentException|OverflowException|ValueError $ex) {
        return [true, 'Rejected out-of-range aggregation: ' . $ex->getMessage()];
    }
});

// 3. The public Itinerary constructor should not allow metrics to contradict path.
testCase('Itinerary constructor enforces graph-metric invariant', function (): array {
    try {
        $it = new Itinerary('Vilnius', 'BER', 2, 1, 1000, 'Sunny',
            metrics: new TripMetrics(100, 1, 0));
        $pathMetrics = $it->inducedPath->evaluateMetrics();
        return [$it->metrics->costCents === $pathMetrics->costCents,
            'itinerary=' . $it->metrics->costCents . ', path=' . $pathMetrics->costCents];
    } catch (InvalidArgumentException|LogicException $ex) {
        return [true, 'Rejected inconsistent initial state: ' . $ex->getMessage()];
    }
});

// 4. If items are meant as an accumulated receipt, collisions should not
// silently erase earlier entries. Alternatively, reject keyed arrays.
testCase('Receipt aggregation does not silently discard item', function (): array {
    try {
        $a = new TripMetrics(10, 0, 0, ['booking' => 'Flight']);
        $b = new TripMetrics(20, 0, 0, ['booking' => 'Hotel']);
        $result = $a->append($b);
        $printed = json_encode($result->items);
        $hasBoth = in_array('Flight', $result->items, true)
                && in_array('Hotel', $result->items, true);
        return [$hasBoth, 'combined receipt items=' . $printed];
    } catch (InvalidArgumentException|ValueError $ex) {
        return [true, 'Rejected non-list receipt data: ' . $ex->getMessage()];
    }
});

// 5. No offers should mean no available offer, not an invented bookable fare.
testCase('Empty flight offers are not turned into fictitious availability', function (): array {
    try {
        $flight = new Flight('F0', 'Demo', 'Berlin', 'BER', 'Vilnius', 'VNO',
            '12:00', 14, 2, 'F', new RouteList([]));
        return [!($flight->cheapestOffer instanceof BookingOffer),
            'fallback provider=' . $flight->cheapestOffer->providerName];
    } catch (InvalidArgumentException|DomainException $ex) {
        return [true, 'Empty offers correctly rejected: ' . $ex->getMessage()];
    }
});

$passed = 0;
foreach ($results as [$name,$ok,$details]) {
    echo ($ok ? '[PASS]' : '[FAIL]') . " {$name}\n       {$details}\n";
    $passed += (int)$ok;
}
echo "\n{$passed}/" . count($results) . " checks passed.\n";
exit($passed === count($results) ? 0 : 1);
