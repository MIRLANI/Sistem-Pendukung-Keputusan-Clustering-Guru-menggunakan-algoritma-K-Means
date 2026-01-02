<?php
class ElbowMethodService
{
    private $kMeansService;
    private $maxK = 3;
    
    public function __construct()
    {
        $this->kMeansService = new KMeansService([
            'max_iterations' => 100,
            'tolerance' => 0.001,
            'max_k' => 3
        ]);
    }
    
    public function findOptimalK($data, $maxK = 3)
    {
        $maxK = min($maxK, $this->maxK);
        $minK = max(2, min(3, count($data)));
        
        $inertias = [];
        $silhouetteScores = [];
        
        for ($k = $minK; $k <= $maxK; $k++) {
            try {
                $result = $this->kMeansService->cluster($data, $k);
                $inertias[$k] = $result['inertia'];
                $silhouetteScores[$k] = $result['silhouette_score'];
            } catch (Exception $e) {
                break;
            }
        }
        
        if (count($inertias) >= 2) {
            $optimalK = 3;
            if (isset($silhouetteScores[2]) && isset($silhouetteScores[3])) {
                if ($silhouetteScores[2] > $silhouetteScores[3]) {
                    $optimalK = 2;
                } else {
                    $optimalK = 3;
                }
            }
        } else {
            $optimalK = $minK;
        }
        
        return [
            'optimal_k' => $optimalK,
            'inertias' => $inertias,
            'silhouette_scores' => $silhouetteScores,
            'elbow_point' => $this->calculateElbowPoint($inertias, true),
            'best_silhouette_k' => $this->getBestSilhouetteScore($silhouetteScores)
        ];
    }
    
    private function calculateElbowPoint($inertias, $returnPoint = false)
    {
        if (count($inertias) < 2) {
            return 3;
        }
        
        $ks = array_keys($inertias);
        $ws = array_values($inertias);
        
        $maxK = max($ks);
        $minK = min($ks);
        $maxW = max($ws);
        $minW = min($ws);
        
        $normalizedKs = [];
        $normalizedWs = [];
        
        foreach ($ks as $i => $k) {
            $normalizedKs[$i] = ($k - $minK) / ($maxK - $minK);
            $normalizedWs[$i] = ($ws[$i] - $minW) / ($maxW - $minW);
        }
        
        $distances = [];
        $x1 = $normalizedKs[0];
        $y1 = $normalizedWs[0];
        $x2 = $normalizedKs[count($normalizedKs) - 1];
        $y2 = $normalizedWs[count($normalizedWs) - 1];
        
        for ($i = 0; $i < count($normalizedKs); $i++) {
            $x0 = $normalizedKs[$i];
            $y0 = $normalizedWs[$i];
            
            $numerator = abs(($y2 - $y1) * $x0 - ($x2 - $x1) * $y0 + $x2 * $y1 - $y2 * $x1);
            $denominator = sqrt(pow($y2 - $y1, 2) + pow($x2 - $x1, 2));
            
            $distances[$ks[$i]] = $denominator > 0 ? $numerator / $denominator : 0;
        }
        
        arsort($distances);
        $elbowK = array_key_first($distances);
        
        if ($returnPoint) {
            return [
                'k' => $elbowK,
                'distance' => $distances[$elbowK],
                'inertia' => $inertias[$elbowK]
            ];
        }
        
        return $elbowK;
    }
    
    private function getBestSilhouetteScore($silhouetteScores)
    {
        if (empty($silhouetteScores)) {
            return null;
        }
        
        arsort($silhouetteScores);
        return array_key_first($silhouetteScores);
    }
}