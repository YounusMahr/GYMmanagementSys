<?php

namespace App\Helpers;

class DietPlanFormatter
{
    /**
     * Best-format output for UI (weekly grid + summary if available).
     */
    public static function toWeeklyGrid(string $content): string
    {
        if (empty(trim($content))) {
            return '<p class="text-muted">' . __('No content available') . '</p>';
        }

        $clean = self::cleanText($content);

        [$summaryLines, $dayBlocks] = self::splitSummaryAndDays($clean);

        $summaryHtml = self::renderSummary($summaryLines);
        $gridHtml = self::renderWeeklyGrid($dayBlocks);

        // Fallback if we couldn't detect days/meals properly
        if ($gridHtml === null) {
            return $summaryHtml . self::simpleTableFormat($clean);
        }

        return $summaryHtml . $gridHtml;
    }

    /**
     * Remove markdown artifacts and separators like ###, **, • -- etc.
     */
    private static function cleanText(string $content): string
    {
        $content = str_replace(["\r\n", "\r"], "\n", $content);
        $content = preg_replace('/[ \t]+/', ' ', $content);

        $lines = explode("\n", $content);
        $out = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            // remove common separators (--, • --, etc.)
            if (preg_match('/^[-•*]*\s*--+\s*[-•*]*$/', $line)) {
                continue;
            }
            $line = preg_replace('/^[-•*]\s*--\s*$/', '', $line);
            $line = preg_replace('/^--+$/', '', $line);

            // remove heading markers like ### Day 1 or ### **Day 1
            $line = preg_replace('/^#+\s*/', '', $line);

            // remove markdown bold/italic wrappers (**text**, *text*)
            $line = preg_replace('/\*\*([^*]+)\*\*/', '$1', $line);
            $line = preg_replace('/__([^_]+)__/', '$1', $line);
            // Remove standalone asterisks at start of line (like "*Breakfast")
            $line = preg_replace('/^\*\s*/', '', $line);

            // normalize bullet prefixes (• item, - item, * item)
            $line = preg_replace('/^[-•*]\s+/', '', $line);

            // normalize tabs and multiple spaces
            $line = preg_replace('/\s*\t\s*/', ' ', $line);
            $line = preg_replace('/\s{2,}/', ' ', $line);
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $out[] = $line;
        }

        return implode("\n", $out);
    }

    /**
     * Split into (summary lines before Day 1) and day blocks.
     *
     * @return array{0: string[], 1: array<int,array{day:string, lines:string[]}>}
     */
    private static function splitSummaryAndDays(string $clean): array
    {
        $lines = explode("\n", $clean);
        $summary = [];
        $blocks = [];

        $currentBlock = null;

        foreach ($lines as $line) {
            $day = self::extractDayLabel($line);
            if ($day !== null) {
                if ($currentBlock !== null) {
                    $blocks[] = $currentBlock;
                }
                $currentBlock = [
                    'day' => $day,
                    'lines' => [],
                ];
                continue;
            }

            if ($currentBlock === null) {
                $summary[] = $line;
            } else {
                $currentBlock['lines'][] = $line;
            }
        }

        if ($currentBlock !== null) {
            $blocks[] = $currentBlock;
        }

        return [$summary, $blocks];
    }

    private static function extractDayLabel(string $line): ?string
    {
        // Match "Day 1", "Day 2", etc. and convert to day names
        if (preg_match('/\bDay\s*(\d{1,2})\b/i', $line, $m)) {
            $dayNum = (int) $m[1];
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            // Day 1 = Monday, Day 2 = Tuesday, etc.
            if ($dayNum >= 1 && $dayNum <= 7) {
                return $days[$dayNum - 1];
            }
            return 'Day ' . $dayNum;
        }

        // Match actual day names
        if (preg_match('/^(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday)\b/i', $line, $m)) {
            return ucfirst(strtolower($m[1]));
        }

        return null;
    }

    private static function normalizeMealKey(string $raw): ?string
    {
        $raw = strtolower(trim($raw));

        if (str_contains($raw, 'breakfast')) {
            return 'breakfast';
        }
        if (str_contains($raw, 'lunch')) {
            return 'lunch';
        }
        if (str_contains($raw, 'dinner')) {
            return 'dinner';
        }
        if (str_contains($raw, 'snack')) {
            return 'snacks';
        }

        return null;
    }

    private static function extractTime(string $line): ?string
    {
        // Examples: 8:00 AM, 1:00 PM, 7:00 PM
        if (preg_match('/\b(\d{1,2}:\d{2}\s*(?:AM|PM))\b/i', $line, $m)) {
            return strtoupper($m[1]);
        }
        return null;
    }

    /**
     * Render summary section (calories/macros/water/vitamins).
     */
    private static function renderSummary(array $summaryLines): string
    {
        $pairs = [];
        $currentMacro = null;
        
        foreach ($summaryLines as $line) {
            // Skip separator lines
            if (preg_match('/^--+$/', $line)) {
                continue;
            }

            // Handle "Macronutrient Distribution:" header
            if (preg_match('/^Macronutrient\s+Distribution\s*:/i', $line)) {
                $currentMacro = 'macros';
                continue;
            }

            // Handle macro items (Protein, Carbohydrates, Fats) under Macronutrient Distribution
            if ($currentMacro === 'macros' && preg_match('/^(Protein|Carbohydrates|Fats)\s*:\s*(.+)$/i', $line, $m)) {
                $macroName = ucfirst(strtolower($m[1]));
                $macroValue = trim($m[2]);
                // Add to existing macros entry or create new one
                if (!empty($pairs) && $pairs[count($pairs) - 1][0] === 'Macronutrient Distribution') {
                    $pairs[count($pairs) - 1][1] .= "\n" . $macroName . ': ' . $macroValue;
                } else {
                    $pairs[] = ['Macronutrient Distribution', $macroName . ': ' . $macroValue];
                }
                continue;
            }

            // Reset macro context if we hit a non-macro line
            if ($currentMacro === 'macros' && !preg_match('/^(Protein|Carbohydrates|Fats)\s*:/i', $line)) {
                $currentMacro = null;
            }

            // "Daily Calorie Target: 2800 3000" / "Daily Water Intake Recommendation: 3 4"
            if (preg_match('/^Daily\s+(.+?)\s*:\s*(.+)$/i', $line, $m)) {
                $k = 'Daily ' . trim($m[1]);
                $v = trim($m[2]);
                $pairs[] = [$k, $v];
                continue;
            }

            // "Key Vitamins and Minerals: Focus on ..."
            if (preg_match('/^Key\s+Vitamins\s+and\s+Minerals\s*:\s*(.+)$/i', $line, $m)) {
                $pairs[] = ['Key Vitamins and Minerals', trim($m[1])];
                continue;
            }

            // Generic "Key: Value" pattern
            if (preg_match('/^(.+?)\s*:\s*(.+)$/', $line, $m)) {
                $k = trim($m[1]);
                $v = trim($m[2]);
                // Skip if already handled above
                if (!in_array($k, ['Daily Calorie Target', 'Daily Water Intake Recommendation', 'Key Vitamins and Minerals', 'Macronutrient Distribution'])) {
                    $pairs[] = [$k, $v];
                }
                continue;
            }

            // Handle note lines at the end
            if (preg_match('/^note\b/i', $line)) {
                $pairs[] = ['Note', $line];
                continue;
            }
        }

        if (empty($pairs)) {
            return '';
        }

        $html = '<div class="table-responsive mb-3">';
        $html .= '<table class="table table-bordered diet-plan-summary-table">';
        $html .= '<thead><tr><th colspan="2">' . __('Daily Targets & Notes') . '</th></tr></thead>';
        $html .= '<tbody>';
        foreach ($pairs as [$k, $v]) {
            $html .= '<tr>';
            $html .= '<th style="width: 35%;">' . htmlspecialchars($k) . '</th>';
            $html .= '<td>' . nl2br(htmlspecialchars($v)) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table></div>';

        return $html;
    }

    /**
     * Render weekly meal table (Days x Meals).
     *
     * @param array<int,array{day:string, lines:string[]}> $dayBlocks
     */
    private static function renderWeeklyGrid(array $dayBlocks): ?string
    {
        if (empty($dayBlocks)) {
            return null;
        }

        $meals = ['breakfast' => 'Breakfast', 'lunch' => 'Lunch', 'dinner' => 'Dinner', 'snacks' => 'Snacks'];
        $week = [];

        foreach ($dayBlocks as $block) {
            $dayLabel = $block['day'];
            $week[$dayLabel] = [
                'breakfast' => ['time' => null, 'items' => []],
                'lunch' => ['time' => null, 'items' => []],
                'dinner' => ['time' => null, 'items' => []],
                'snacks' => ['time' => null, 'items' => []],
            ];

            $currentMeal = null;
            foreach ($block['lines'] as $line) {
                // detect meal header lines like "Breakfast 8:00 AM" or "Lunch 1:00 PM Chicken Biryani"
                if (preg_match('/^(Breakfast|Lunch|Dinner|Snack|Snacks|Morning\s+Snack|Evening\s+Snack)\b(.*)$/i', $line, $m)) {
                    $mealKey = self::normalizeMealKey($m[1]);
                    if ($mealKey !== null) {
                        $currentMeal = $mealKey;
                        // Extract time if present
                        $t = self::extractTime($line) ?? self::extractTime(trim($m[2] ?? ''));
                        if ($t) {
                            $week[$dayLabel][$mealKey]['time'] = $t;
                        }
                        // Handle cases where meal name and first item are on same line
                        // e.g., "Lunch 1:00 PM Chicken Biryani" or "Chicken Biryani 1"
                        $rest = trim($m[2] ?? '');
                        // Remove time from rest
                        $rest = preg_replace('/\b\d{1,2}:\d{2}\s*(?:AM|PM)\b/i', '', $rest);
                        $rest = trim($rest);
                        // Remove standalone numbers (like "1" after "Chicken Biryani")
                        $rest = preg_replace('/\s+\d+\s*$/', '', $rest);
                        $rest = trim($rest);
                        if ($rest !== '' && !preg_match('/^\d+\s*(kcal|cal|calories?)?$/i', $rest)) {
                            $week[$dayLabel][$mealKey]['items'][] = $rest;
                        }
                        continue;
                    }
                }

                // if we have a meal active, treat lines as items
                if ($currentMeal !== null) {
                    // ignore calorie-only line like "Snacks 500" or "500"
                    if (preg_match('/^\d+\s*(kcal|cal|calories?)?$/i', $line)) {
                        continue;
                    }

                    // Skip separator lines
                    if (preg_match('/^--+$/', $line)) {
                        continue;
                    }

                    // Skip note lines (handled in summary)
                    if (preg_match('/^note\b/i', $line)) {
                        continue;
                    }

                    // Clean up the item line and add it
                    $item = trim($line);
                    if ($item !== '') {
                        $week[$dayLabel][$currentMeal]['items'][] = $item;
                    }
                }
            }
        }

        // If no items detected at all, fallback
        $totalItems = 0;
        foreach ($week as $day => $dayData) {
            foreach (array_keys($meals) as $k) {
                $totalItems += count($dayData[$k]['items']);
            }
        }
        if ($totalItems === 0) {
            return null;
        }

        $html = '<div class="table-responsive">';
        $html .= '<table class="table table-bordered diet-week-grid" style="border-collapse: collapse;">';
        $html .= '<thead><tr>';
        $html .= '<th class="diet-week-grid-day-col">' . __('Day') . '</th>';
        foreach ($meals as $k => $label) {
            $html .= '<th class="diet-week-grid-meal-head">' . __($label) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        foreach ($week as $dayLabel => $dayData) {
            $html .= '<tr>';
            $html .= '<th class="diet-week-grid-day">' . htmlspecialchars($dayLabel) . '</th>';
            foreach (array_keys($meals) as $mealKey) {
                $cell = $dayData[$mealKey];
                $html .= '<td class="diet-week-grid-cell">';
                // Don't show time in cells (reference image doesn't show times)
                if (!empty($cell['items'])) {
                    // Format items as simple line breaks (no bullets, matching reference image)
                    $itemsHtml = '';
                    foreach ($cell['items'] as $it) {
                        $itemsHtml .= htmlspecialchars($it) . '<br>';
                    }
                    $html .= rtrim($itemsHtml, '<br>');
                } else {
                    $html .= '<span class="text-muted">-</span>';
                }
                $html .= '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    /**
     * Format diet plan content into HTML table
     */
    public static function formatToTable(string $content): string
    {
        if (empty($content)) {
            return '<p class="text-muted">' . __('No content available') . '</p>';
        }

        // Try to parse and format the content
        $content = trim($content);
        
        // Split content into lines
        $lines = explode("\n", $content);
        
        $html = '<div class="table-responsive">';
        $html .= '<table class="table table-bordered table-striped diet-plan-table">';
        
        $currentDay = null;
        $currentMeal = null;
        $dayRows = [];
        $isInTable = false;
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            if (empty($line)) {
                continue;
            }
            
            // Check if it's a day header (Day 1, Day 2, Monday, Tuesday, etc.)
            if (preg_match('/^(?:Day\s+(\d+)|Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday)/i', $line, $matches)) {
                // Close previous day's table if exists
                if (!empty($dayRows) && $isInTable) {
                    $html .= '</tbody></table></div></td></tr>';
                    $dayRows = [];
                    $isInTable = false;
                }
                
                $dayName = $matches[0];
                $dayNumber = $matches[1] ?? '';
                
                // Start new day section
                $html .= '<tr>';
                $html .= '<td colspan="3" class="day-header bg-primary text-white"><strong>' . htmlspecialchars($dayName) . '</strong></td>';
                $html .= '</tr>';
                
                // Start meal table for this day
                $html .= '<tr><td colspan="3" class="p-0">';
                $html .= '<div class="table-responsive">';
                $html .= '<table class="table table-sm table-bordered mb-0">';
                $html .= '<thead class="table-light">';
                $html .= '<tr><th style="width: 20%;">' . __('Meal') . '</th>';
                $html .= '<th style="width: 60%;">' . __('Food Items') . '</th>';
                $html .= '<th style="width: 20%;">' . __('Timing/Notes') . '</th></tr>';
                $html .= '</thead><tbody>';
                $isInTable = true;
                
                continue;
            }
            
            // Check if it's a meal header (Breakfast, Lunch, Dinner, Snack, etc.)
            if (preg_match('/^(Breakfast|Lunch|Dinner|Snack|Morning\s+Snack|Evening\s+Snack|Pre-workout|Post-workout)/i', $line, $matches)) {
                $mealName = $matches[1];
                $html .= '<tr>';
                $html .= '<td><strong>' . htmlspecialchars(ucwords(strtolower($mealName))) . '</strong></td>';
                $html .= '<td>';
                $html .= '<td>';
                $currentMeal = $mealName;
                continue;
            }
            
            // If we're in a table structure
            if ($isInTable) {
                // Check if line contains timing or calories
                if (preg_match('/(\d+:\d+|\d+\s*(?:AM|PM|calories?|kcal))/i', $line)) {
                    // This is timing/notes column
                    if (!empty($dayRows)) {
                        // Close previous food items cell
                        $lastRow = array_pop($dayRows);
                        $html .= $lastRow . '</td>';
                        $html .= '<td>' . htmlspecialchars($line) . '</td>';
                        $html .= '</tr>';
                    }
                } elseif (preg_match('/^[-•*]\s*(.+)/', $line, $matches)) {
                    // List item
                    if (empty($dayRows)) {
                        $html .= '<td>';
                        $dayRows[] = '';
                    }
                    $html .= '• ' . htmlspecialchars(trim($matches[1])) . '<br>';
                } elseif (!empty($currentMeal)) {
                    // Regular content line
                    if (empty($dayRows)) {
                        $html .= '<td>';
                        $dayRows[] = '';
                    }
                    $html .= htmlspecialchars($line) . '<br>';
                }
            } else {
                // If not in table format, check for common patterns
                if (preg_match('/^[-•*]\s*(.+)/', $line, $matches)) {
                    // It's a list item, but no table structure detected
                    // Create a simpler format
                    if (empty($isInTable)) {
                        $html .= '<tr><td colspan="3">' . htmlspecialchars($line) . '</td></tr>';
                    }
                }
            }
        }
        
        // Close any open table structure
        if ($isInTable && !empty($dayRows)) {
            // Close last row
            $html .= '</td><td></td></tr>';
        }
        
        if ($isInTable) {
            $html .= '</tbody></table></div></td></tr>';
        }
        
        // If no table structure was created, format as simple table
        if (!$isInTable) {
            $html .= '<tbody>';
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $html .= '<tr><td colspan="3">' . nl2br(htmlspecialchars($line)) . '</td></tr>';
                }
            }
            $html .= '</tbody>';
        }
        
        $html .= '</table></div>';
        
        return $html;
    }
    
    /**
     * Simple table format - splits content by lines and creates rows
     */
    public static function simpleTableFormat(string $content): string
    {
        if (empty($content)) {
            return '<p class="text-muted">' . __('No content available') . '</p>';
        }
        
        // Ensure we are not showing markdown artifacts even in fallback
        $content = self::cleanText($content);
        $lines = explode("\n", $content);
        
        $html = '<div class="table-responsive">';
        $html .= '<table class="table table-bordered table-striped diet-plan-table">';
        $html .= '<thead class="table-dark">';
        $html .= '<tr><th style="width: 20%;">' . __('Day/Meal') . '</th>';
        $html .= '<th style="width: 55%;">' . __('Food Items & Description') . '</th>';
        $html .= '<th style="width: 25%;">' . __('Timing/Calories') . '</th></tr>';
        $html .= '</thead><tbody>';
        
        $currentDay = null;
        
        foreach ($lines as $index => $line) {
            $line = trim($line);
            
            if (empty($line)) {
                continue;
            }
            
            // Check if it's a day header
            if (preg_match('/^(?:Day\s+(\d+)|Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday)/i', $line, $matches)) {
                $dayName = $matches[0];
                $html .= '<tr class="table-primary">';
                $html .= '<td colspan="3"><strong><i class="fas fa-calendar-day"></i> ' . htmlspecialchars($dayName) . '</strong></td>';
                $html .= '</tr>';
                $currentDay = $dayName;
                continue;
            }
            
            // Check if it's a meal header
            if (preg_match('/^(Breakfast|Lunch|Dinner|Snack|Morning\s+Snack|Evening\s+Snack|Pre-workout|Post-workout)/i', $line, $matches)) {
                $mealName = $matches[1];
                $icon = self::getMealIcon($mealName);
                $html .= '<tr class="table-info">';
                $html .= '<td><strong>' . $icon . ' ' . htmlspecialchars(ucwords(strtolower($mealName))) . '</strong></td>';
                $html .= '<td></td>';
                $html .= '<td></td>';
                $html .= '</tr>';
                continue;
            }
            
            // Regular content line
            // Try to split by common patterns (e.g., "Food item - 8:00 AM" or "Food item (300 calories)")
            if (preg_match('/^[-•*]\s*(.+?)(?:\s*-\s*|\s*\(|\s*\[)(\d+(?::\d+)?(?:\s*(?:AM|PM))?|\d+\s*(?:calories?|kcal)).*(?:\)|\]|$)/i', $line, $matches)) {
                // Has food item and timing/calories
                $html .= '<tr>';
                $html .= '<td></td>';
                $html .= '<td>' . htmlspecialchars(trim($matches[1])) . '</td>';
                $html .= '<td><small>' . htmlspecialchars(trim($matches[2])) . '</small></td>';
                $html .= '</tr>';
            } elseif (preg_match('/^[-•*]\s*(.+)/', $line, $matches)) {
                // Simple list item
                $html .= '<tr>';
                $html .= '<td></td>';
                $html .= '<td colspan="2">• ' . htmlspecialchars(trim($matches[1])) . '</td>';
                $html .= '</tr>';
            } else {
                // Regular line - check if it contains timing/calorie info
                if (preg_match('/(\d+(?::\d+)?(?:\s*(?:AM|PM))?|\d+\s*(?:calories?|kcal))/i', $line)) {
                    // Has timing/calorie info
                    $parts = preg_split('/(\d+(?::\d+)?(?:\s*(?:AM|PM))?|\d+\s*(?:calories?|kcal))/i', $line, 2, PREG_SPLIT_DELIM_CAPTURE);
                    if (count($parts) >= 3) {
                        $html .= '<tr>';
                        $html .= '<td></td>';
                        $html .= '<td>' . htmlspecialchars(trim($parts[0])) . '</td>';
                        $html .= '<td><small>' . htmlspecialchars(trim($parts[1])) . '</small></td>';
                        $html .= '</tr>';
                    } else {
                        $html .= '<tr>';
                        $html .= '<td></td>';
                        $html .= '<td colspan="2">' . nl2br(htmlspecialchars($line)) . '</td>';
                        $html .= '</tr>';
                    }
                } else {
                    // Regular line
                    $html .= '<tr>';
                    $html .= '<td></td>';
                    $html .= '<td colspan="2">' . nl2br(htmlspecialchars($line)) . '</td>';
                    $html .= '</tr>';
                }
            }
        }
        
        $html .= '</tbody></table></div>';
        
        return $html;
    }
    
    /**
     * Get icon for meal type
     */
    private static function getMealIcon(string $meal): string
    {
        $meal = strtolower($meal);
        if (strpos($meal, 'breakfast') !== false) {
            return '<i class="fas fa-sun"></i>';
        } elseif (strpos($meal, 'lunch') !== false) {
            return '<i class="fas fa-sun"></i>';
        } elseif (strpos($meal, 'dinner') !== false) {
            return '<i class="fas fa-moon"></i>';
        } elseif (strpos($meal, 'snack') !== false) {
            return '<i class="fas fa-cookie-bite"></i>';
        }
        return '<i class="fas fa-utensils"></i>';
    }
}

