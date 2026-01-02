<?php
class KMeansService
{
    private $maxIterations = 300;
    private $tolerance = 0.0001;
    private $distanceMetric = 'euclidean';
    private $initializationMethod = 'kmeans++';
    private $maxK = 3;
    
    public function __construct($config = [])
    {
        if (isset($config['max_iterations'])) {
            $this->maxIterations = $config['max_iterations'];
        }
        if (isset($config['tolerance'])) {
            $this->tolerance = $config['tolerance'];
        }
        if (isset($config['distance_metric'])) {
            $this->distanceMetric = $config['distance_metric'];
        }
        if (isset($config['initialization'])) {
            $this->initializationMethod = $config['initialization'];
        }
        if (isset($config['max_k'])) {
            $this->maxK = $config['max_k'];
        }
    }
    
    public function cluster($data, $k)
    {
        // Batasi maksimal 3 cluster
        if ($k > $this->maxK) {
            $k = $this->maxK;
        }
        
        $n = count($data);
        if ($n < $k) {
            throw new Exception("Jumlah data ($n) kurang dari jumlah cluster ($k)");
        }
        
        $dimensions = count($data[0]);
        
        // Validasi data
        $this->validateData($data);
        
        // Normalisasi data
        $normalizedData = $this->normalizeData($data);
        
        // Inisialisasi centroid
        if ($this->initializationMethod === 'kmeans++') {
            $centroids = $this->initializeCentroidsKMeansPlusPlus($normalizedData, $k);
        } else {
            $centroids = $this->initializeCentroidsRandom($normalizedData, $k);
        }
        
        $iterations = 0;
        $assignments = array_fill(0, $n, -1);
        $prevAssignments = [];
        $bestCentroids = $centroids;
        $bestAssignments = $assignments;
        $bestInertia = PHP_FLOAT_MAX;
        
        // Multiple runs untuk hasil lebih baik
        $runs = 3;
        
        for ($run = 0; $run < $runs; $run++) {
            if ($run > 0) {
                $centroids = $this->initializeCentroidsKMeansPlusPlus($normalizedData, $k);
            }
            
            $iterations = 0;
            $assignments = array_fill(0, $n, -1);
            $prevAssignments = [];
            $converged = false;
            
            while ($iterations < $this->maxIterations && !$converged) {
                $assignments = $this->assignToCentroids($normalizedData, $centroids);
                
                if ($this->hasConverged($assignments, $prevAssignments)) {
                    $converged = true;
                    continue;
                }
                
                $newCentroids = $this->updateCentroids($normalizedData, $assignments, $k, $dimensions);
                
                if ($this->centroidsConverged($centroids, $newCentroids)) {
                    $converged = true;
                }
                
                $centroids = $newCentroids;
                $prevAssignments = $assignments;
                $iterations++;
            }
            
            $finalInertia = $this->calculateInertia($normalizedData, $centroids, $assignments);
            
            if ($finalInertia < $bestInertia) {
                $bestInertia = $finalInertia;
                $bestCentroids = $centroids;
                $bestAssignments = $assignments;
            }
        }
        
        // Beri label cluster berdasarkan kualitas
        $labeledAssignments = $this->labelClustersByQuality($bestCentroids, $bestAssignments);
        
        return [
            'centroids' => $bestCentroids,
            'assignments' => $labeledAssignments,
            'inertia' => $bestInertia,
            'iterations' => $iterations,
            'silhouette_score' => $this->calculateSilhouetteScore($normalizedData, $bestAssignments),
            'davies_bouldin_index' => $this->calculateDaviesBouldinIndex($normalizedData, $bestCentroids, $bestAssignments)
        ];
    }
    
    private function initializeCentroidsKMeansPlusPlus($data, $k)
    {
        $n = count($data);
        $dimensions = count($data[0]);
        $centroids = [];
        
        // 1. Pilih centroid pertama secara acak
        $firstIndex = rand(0, $n - 1);
        $centroids[] = $data[$firstIndex];
        
        // 2. Pilih centroid berikutnya
        for ($i = 1; $i < $k; $i++) {
            $distances = [];
            $totalDistance = 0;
            
            foreach ($data as $point) {
                $minDistance = PHP_FLOAT_MAX;
                
                foreach ($centroids as $centroid) {
                    $distance = $this->calculateDistance($point, $centroid);
                    if ($distance < $minDistance) {
                        $minDistance = $distance;
                    }
                }
                
                $distances[] = $minDistance;
                $totalDistance += $minDistance * $minDistance;
            }
            
            $randomValue = mt_rand() / mt_getrandmax() * $totalDistance;
            $cumulative = 0;
            
            for ($j = 0; $j < $n; $j++) {
                $cumulative += $distances[$j] * $distances[$j];
                if ($cumulative >= $randomValue) {
                    $centroids[] = $data[$j];
                    break;
                }
            }
        }
        
        return $centroids;
    }
    
    private function initializeCentroidsRandom($data, $k)
    {
        $n = count($data);
        $centroids = [];
        
        $randomIndices = array_rand(range(0, $n - 1), $k);
        if (!is_array($randomIndices)) {
            $randomIndices = [$randomIndices];
        }
        
        foreach ($randomIndices as $index) {
            $centroids[] = $data[$index];
        }
        
        return $centroids;
    }
    
    private function assignToCentroids($data, $centroids)
    {
        $n = count($data);
        $k = count($centroids);
        $assignments = [];
        
        for ($i = 0; $i < $n; $i++) {
            $minDistance = PHP_FLOAT_MAX;
            $cluster = 0;
            
            for ($j = 0; $j < $k; $j++) {
                $distance = $this->calculateDistance($data[$i], $centroids[$j]);
                
                if ($distance < $minDistance) {
                    $minDistance = $distance;
                    $cluster = $j;
                }
            }
            
            $assignments[$i] = $cluster;
        }
        
        return $assignments;
    }
    
    private function updateCentroids($data, $assignments, $k, $dimensions)
    {
        $centroids = array_fill(0, $k, array_fill(0, $dimensions, 0));
        $counts = array_fill(0, $k, 0);
        
        for ($i = 0; $i < count($assignments); $i++) {
            $cluster = $assignments[$i];
            $counts[$cluster]++;
            
            for ($d = 0; $d < $dimensions; $d++) {
                $centroids[$cluster][$d] += $data[$i][$d];
            }
        }
        
        for ($j = 0; $j < $k; $j++) {
            if ($counts[$j] > 0) {
                for ($d = 0; $d < $dimensions; $d++) {
                    $centroids[$j][$d] /= $counts[$j];
                }
            } else {
                $randomIndex = rand(0, count($data) - 1);
                $centroids[$j] = $data[$randomIndex];
            }
        }
        
        return $centroids;
    }
    
    private function calculateInertia($data, $centroids, $assignments)
    {
        $inertia = 0;
        $n = count($data);
        
        for ($i = 0; $i < $n; $i++) {
            $cluster = $assignments[$i];
            $distance = $this->calculateDistance($data[$i], $centroids[$cluster]);
            $inertia += $distance * $distance;
        }
        
        return $inertia;
    }
    
    private function calculateSilhouetteScore($data, $assignments)
    {
        $n = count($data);
        if ($n <= 1) return 0;
        
        $clusters = array_unique($assignments);
        $k = count($clusters);
        
        if ($k <= 1) return 0;
        
        $silhouetteScores = [];
        
        for ($i = 0; $i < $n; $i++) {
            $a = $this->calculateAverageDistance($data[$i], $data, $assignments, $assignments[$i], true);
            
            $b = PHP_FLOAT_MAX;
            foreach ($clusters as $cluster) {
                if ($cluster != $assignments[$i]) {
                    $distance = $this->calculateAverageDistance($data[$i], $data, $assignments, $cluster, false);
                    if ($distance < $b) {
                        $b = $distance;
                    }
                }
            }
            
            if ($a == 0 && $b == 0) {
                $silhouetteScores[$i] = 0;
            } else {
                $silhouetteScores[$i] = ($b - $a) / max($a, $b);
            }
        }
        
        return array_sum($silhouetteScores) / $n;
    }
    
    private function calculateDaviesBouldinIndex($data, $centroids, $assignments)
    {
        $clusters = array_unique($assignments);
        $k = count($clusters);
        
        if ($k <= 1) return 0;
        
        $S = [];
        foreach ($clusters as $cluster) {
            $clusterPoints = [];
            foreach ($data as $index => $point) {
                if ($assignments[$index] == $cluster) {
                    $clusterPoints[] = $point;
                }
            }
            
            $intraDistances = [];
            $count = count($clusterPoints);
            for ($i = 0; $i < $count; $i++) {
                for ($j = $i + 1; $j < $count; $j++) {
                    $intraDistances[] = $this->calculateDistance($clusterPoints[$i], $clusterPoints[$j]);
                }
            }
            
            $S[$cluster] = count($intraDistances) > 0 ? array_sum($intraDistances) / count($intraDistances) : 0;
        }
        
        $R = [];
        for ($i = 0; $i < $k; $i++) {
            $R[$i] = [];
            for ($j = 0; $j < $k; $j++) {
                if ($i != $j) {
                    $Mij = $this->calculateDistance($centroids[$i], $centroids[$j]);
                    $R[$i][$j] = ($S[$i] + $S[$j]) / $Mij;
                }
            }
        }
        
        $DBI = 0;
        for ($i = 0; $i < $k; $i++) {
            $DBI += max($R[$i]);
        }
        
        return $DBI / $k;
    }
    
    private function calculateAverageDistance($point, $data, $assignments, $cluster, $sameCluster)
    {
        $distances = [];
        
        foreach ($data as $index => $otherPoint) {
            if ($sameCluster && $assignments[$index] == $cluster) {
                if ($point !== $otherPoint) {
                    $distances[] = $this->calculateDistance($point, $otherPoint);
                }
            } elseif (!$sameCluster && $assignments[$index] == $cluster) {
                $distances[] = $this->calculateDistance($point, $otherPoint);
            }
        }
        
        return count($distances) > 0 ? array_sum($distances) / count($distances) : 0;
    }
    
    private function labelClustersByQuality($centroids, $assignments)
    {
        $centroidAverages = [];
        foreach ($centroids as $index => $centroid) {
            $centroidAverages[$index] = array_sum($centroid) / count($centroid);
        }
        
        arsort($centroidAverages);
        
        $labels = [];
        $rank = 0;
        foreach ($centroidAverages as $centroidIndex => $average) {
            if ($rank == 0) {
                $labels[$centroidIndex] = 'Terbaik';
            } elseif ($rank == 1) {
                $labels[$centroidIndex] = 'Baik';
            } else {
                $labels[$centroidIndex] = 'Perlu Bimbingan';
            }
            $rank++;
        }
        
        $labeledAssignments = [];
        foreach ($assignments as $pointIndex => $clusterIndex) {
            $labeledAssignments[$pointIndex] = [
                'cluster' => $clusterIndex,
                'label' => $labels[$clusterIndex] ?? 'Cluster ' . ($clusterIndex + 1)
            ];
        }
        
        return $labeledAssignments;
    }
    
    private function calculateDistance($point1, $point2)
    {
        $dimensions = count($point1);
        $sum = 0;
        
        for ($i = 0; $i < $dimensions; $i++) {
            $diff = $point1[$i] - $point2[$i];
            $sum += $diff * $diff;
        }
        
        return sqrt($sum);
    }
    
    private function hasConverged($assignments, $prevAssignments)
    {
        if (empty($prevAssignments)) {
            return false;
        }
        
        $changed = 0;
        $total = count($assignments);
        
        for ($i = 0; $i < $total; $i++) {
            if ($assignments[$i] != $prevAssignments[$i]) {
                $changed++;
            }
        }
        
        return ($changed / $total) < $this->tolerance;
    }
    
    private function centroidsConverged($oldCentroids, $newCentroids)
    {
        $maxChange = 0;
        $k = count($oldCentroids);
        
        for ($i = 0; $i < $k; $i++) {
            $change = $this->calculateDistance($oldCentroids[$i], $newCentroids[$i]);
            if ($change > $maxChange) {
                $maxChange = $change;
            }
        }
        
        return $maxChange < $this->tolerance;
    }
    
    private function normalizeData($data)
    {
        $n = count($data);
        if ($n == 0) return $data;
        
        $dimensions = count($data[0]);
        $normalized = $data;
        
        $mins = array_fill(0, $dimensions, PHP_FLOAT_MAX);
        $maxs = array_fill(0, $dimensions, PHP_FLOAT_MIN);
        
        foreach ($data as $point) {
            for ($d = 0; $d < $dimensions; $d++) {
                if ($point[$d] < $mins[$d]) $mins[$d] = $point[$d];
                if ($point[$d] > $maxs[$d]) $maxs[$d] = $point[$d];
            }
        }
        
        for ($i = 0; $i < $n; $i++) {
            for ($d = 0; $d < $dimensions; $d++) {
                $range = $maxs[$d] - $mins[$d];
                if ($range > 0) {
                    $normalized[$i][$d] = ($data[$i][$d] - $mins[$d]) / $range;
                } else {
                    $normalized[$i][$d] = 0;
                }
            }
        }
        
        return $normalized;
    }
    
    private function validateData($data)
    {
        if (empty($data)) {
            throw new Exception("Data tidak boleh kosong");
        }
        
        $dimensions = count($data[0]);
        foreach ($data as $index => $point) {
            if (count($point) != $dimensions) {
                throw new Exception("Semua titik data harus memiliki dimensi yang sama");
            }
            
            foreach ($point as $value) {
                if (!is_numeric($value)) {
                    throw new Exception("Semua nilai data harus numerik");
                }
            }
        }
    }
}