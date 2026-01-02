<?php
class KMeansService
{

    

    private $maxIterations = 300; // Maksimal iterasi ditingkatkan
    private $tolerance = 0.0001;  // Toleransi diperketat
    private $minClusterSize = 1;  // Ukuran cluster minimum
    private $distanceMetric = 'euclidean'; // Default metric
    private $initializationMethod = 'kmeans++'; // Metode inisialisasi
    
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
    }
    
    public function cluster($data, $k)
    {
        $n = count($data);
        if ($n < $k) {
            throw new Exception("Jumlah data ($n) kurang dari jumlah cluster ($k)");
        }
        
        $dimensions = count($data[0]);
        
        // Validasi data
        $this->validateData($data);
        
        // Normalisasi data (opsional, untuk metrik tertentu)
        $normalizedData = $this->normalizeData($data);
        
        // Inisialisasi centroid dengan metode yang dipilih
        if ($this->initializationMethod === 'kmeans++') {
            $centroids = $this->initializeCentroidsKMeansPlusPlus($normalizedData, $k);
        } else {
            $centroids = $this->initializeCentroidsRandom($normalizedData, $k);
        }
        
        $iterations = 0;
        $assignments = array_fill(0, $n, -1);
        $prevAssignments = [];
        $inertiaHistory = [];
        $bestCentroids = $centroids;
        $bestAssignments = $assignments;
        $bestInertia = PHP_FLOAT_MAX;
        
        // Multiple runs untuk menghindari local minima
        $runs = 5;
        $results = [];
        
        for ($run = 0; $run < $runs; $run++) {
            if ($run > 0) {
                // Inisialisasi ulang dengan metode berbeda
                if ($run % 2 == 0) {
                    $centroids = $this->initializeCentroidsKMeansPlusPlus($normalizedData, $k);
                } else {
                    $centroids = $this->initializeCentroidsFarthest($normalizedData, $k);
                }
            }
            
            $iterations = 0;
            $assignments = array_fill(0, $n, -1);
            $prevAssignments = [];
            $converged = false;
            
            while ($iterations < $this->maxIterations && !$converged) {
                // Assign setiap titik ke centroid terdekat
                $assignments = $this->assignToCentroids($normalizedData, $centroids);
                
                // Hitung inertia (WCSS - Within-Cluster Sum of Squares)
                $inertia = $this->calculateInertia($normalizedData, $centroids, $assignments);
                $inertiaHistory[] = $inertia;
                
                // Cek konvergensi
                if ($this->hasConverged($assignments, $prevAssignments)) {
                    $converged = true;
                    
                    // Handle empty clusters
                    $this->handleEmptyClusters($normalizedData, $centroids, $assignments);
                    continue;
                }
                
                // Update centroid dengan weighted mean
                $newCentroids = $this->updateCentroids($normalizedData, $assignments, $k, $dimensions);
                
                // Cek perubahan centroid
                if ($this->centroidsConverged($centroids, $newCentroids)) {
                    $converged = true;
                }
                
                $centroids = $newCentroids;
                $prevAssignments = $assignments;
                $iterations++;
            }
            
            // Hitung inertia akhir
            $finalInertia = $this->calculateInertia($normalizedData, $centroids, $assignments);
            
            // Simpan hasil terbaik
            if ($finalInertia < $bestInertia) {
                $bestInertia = $finalInertia;
                $bestCentroids = $centroids;
                $bestAssignments = $assignments;
            }
            
            $results[] = [
                'centroids' => $centroids,
                'assignments' => $assignments,
                'inertia' => $finalInertia,
                'iterations' => $iterations
            ];
        }
        
        // Kembalikan hasil terbaik
        return [
            'centroids' => $bestCentroids,
            'assignments' => $bestAssignments,
            'inertia' => $bestInertia,
            'iterations' => $iterations,
            'inertia_history' => $inertiaHistory,
            'silhouette_score' => $this->calculateSilhouetteScore($normalizedData, $bestAssignments),
            'davies_bouldin_index' => $this->calculateDaviesBouldinIndex($normalizedData, $bestCentroids, $bestAssignments)
        ];
    }
    
    /**
     * K-Means++ Initialization
     * Metode inisialisasi yang lebih cerdas untuk menghindari local minima
     */
    private function initializeCentroidsKMeansPlusPlus($data, $k)
    {
        $n = count($data);
        $dimensions = count($data[0]);
        $centroids = [];
        
        // 1. Pilih centroid pertama secara acak
        $firstIndex = rand(0, $n - 1);
        $centroids[] = $data[$firstIndex];
        
        // 2. Pilih centroid berikutnya berdasarkan probabilitas jarak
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
                $totalDistance += $minDistance * $minDistance; // Kuadrat jarak
            }
            
            // Pilih titik berikutnya dengan probabilitas proporsional ke kuadrat jarak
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
    
    /**
     * Inisialisasi dengan Farthest Point
     */
    private function initializeCentroidsFarthest($data, $k)
    {
        $n = count($data);
        $centroids = [];
        
        // Pilih titik pertama secara acak
        $firstIndex = rand(0, $n - 1);
        $centroids[] = $data[$firstIndex];
        
        // Pilih titik terjauh dari centroid yang sudah ada
        for ($i = 1; $i < $k; $i++) {
            $maxDistance = -1;
            $farthestIndex = -1;
            
            foreach ($data as $index => $point) {
                $minDistance = PHP_FLOAT_MAX;
                
                foreach ($centroids as $centroid) {
                    $distance = $this->calculateDistance($point, $centroid);
                    if ($distance < $minDistance) {
                        $minDistance = $distance;
                    }
                }
                
                if ($minDistance > $maxDistance) {
                    $maxDistance = $minDistance;
                    $farthestIndex = $index;
                }
            }
            
            if ($farthestIndex !== -1) {
                $centroids[] = $data[$farthestIndex];
            }
        }
        
        return $centroids;
    }
    
    /**
     * Inisialisasi random sederhana
     */
    private function initializeCentroidsRandom($data, $k)
    {
        $n = count($data);
        $centroids = [];
        
        // Pilih K titik secara acak tanpa pengulangan
        $randomIndices = array_rand(range(0, $n - 1), $k);
        if (!is_array($randomIndices)) {
            $randomIndices = [$randomIndices];
        }
        
        foreach ($randomIndices as $index) {
            $centroids[] = $data[$index];
        }
        
        return $centroids;
    }
    
    /**
     * Assign titik ke centroid terdekat dengan parallel distance calculation
     */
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
    
    /**
     * Update centroid dengan weighted mean dan penanganan cluster kosong
     */
    private function updateCentroids($data, $assignments, $k, $dimensions)
    {
        $centroids = array_fill(0, $k, array_fill(0, $dimensions, 0));
        $counts = array_fill(0, $k, 0);
        
        // Hitung jumlah titik per cluster
        for ($i = 0; $i < count($assignments); $i++) {
            $cluster = $assignments[$i];
            $counts[$cluster]++;
            
            for ($d = 0; $d < $dimensions; $d++) {
                $centroids[$cluster][$d] += $data[$i][$d];
            }
        }
        
        // Hitung rata-rata dan handle empty clusters
        for ($j = 0; $j < $k; $j++) {
            if ($counts[$j] > 0) {
                for ($d = 0; $d < $dimensions; $d++) {
                    $centroids[$j][$d] /= $counts[$j];
                }
            } else {
                // Jika cluster kosong, inisialisasi ulang dengan titik acak
                $randomIndex = rand(0, count($data) - 1);
                $centroids[$j] = $data[$randomIndex];
            }
        }
        
        return $centroids;
    }
    
    /**
     * Hitung inertia (Within-Cluster Sum of Squares)
     */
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
    
    /**
     * Hitung Silhouette Score untuk evaluasi kualitas clustering
     */
    private function calculateSilhouetteScore($data, $assignments)
    {
        $n = count($data);
        if ($n <= 1) return 0;
        
        $silhouetteScores = [];
        $clusters = array_unique($assignments);
        $k = count($clusters);
        
        if ($k <= 1) return 0;
        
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
    
    /**
     * Hitung Davies-Bouldin Index
     */
    private function calculateDaviesBouldinIndex($data, $centroids, $assignments)
    {
        $clusters = array_unique($assignments);
        $k = count($clusters);
        
        if ($k <= 1) return 0;
        
        // Hitung rata-rata jarak intra-cluster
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
        
        // Hitung jarak antar centroid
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
        
        // Hitung DBI
        $DBI = 0;
        for ($i = 0; $i < $k; $i++) {
            $DBI += max($R[$i]);
        }
        
        return $DBI / $k;
    }
    
    /**
     * Hitung rata-rata jarak untuk Silhouette
     */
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
    
    /**
     * Fungsi jarak dengan beberapa pilihan metric
     */
    private function calculateDistance($point1, $point2)
    {
        $dimensions = count($point1);
        
        switch ($this->distanceMetric) {
            case 'manhattan':
                return $this->manhattanDistance($point1, $point2, $dimensions);
                
            case 'cosine':
                return $this->cosineDistance($point1, $point2, $dimensions);
                
            case 'chebyshev':
                return $this->chebyshevDistance($point1, $point2, $dimensions);
                
            case 'euclidean':
            default:
                return $this->euclideanDistance($point1, $point2, $dimensions);
        }
    }
    
    private function euclideanDistance($point1, $point2, $dimensions)
    {
        $sum = 0;
        for ($i = 0; $i < $dimensions; $i++) {
            $diff = $point1[$i] - $point2[$i];
            $sum += $diff * $diff;
        }
        return sqrt($sum);
    }
    
    private function manhattanDistance($point1, $point2, $dimensions)
    {
        $sum = 0;
        for ($i = 0; $i < $dimensions; $i++) {
            $sum += abs($point1[$i] - $point2[$i]);
        }
        return $sum;
    }
    
    private function cosineDistance($point1, $point2, $dimensions)
    {
        $dotProduct = 0;
        $norm1 = 0;
        $norm2 = 0;
        
        for ($i = 0; $i < $dimensions; $i++) {
            $dotProduct += $point1[$i] * $point2[$i];
            $norm1 += $point1[$i] * $point1[$i];
            $norm2 += $point2[$i] * $point2[$i];
        }
        
        if ($norm1 == 0 || $norm2 == 0) {
            return 1; // Maximum distance for zero vectors
        }
        
        $cosineSimilarity = $dotProduct / (sqrt($norm1) * sqrt($norm2));
        return 1 - $cosineSimilarity; // Convert similarity to distance
    }
    
    private function chebyshevDistance($point1, $point2, $dimensions)
    {
        $maxDiff = 0;
        for ($i = 0; $i < $dimensions; $i++) {
            $diff = abs($point1[$i] - $point2[$i]);
            if ($diff > $maxDiff) {
                $maxDiff = $diff;
            }
        }
        return $maxDiff;
    }
    
    /**
     * Cek konvergensi berdasarkan perubahan assignment
     */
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
    
    /**
     * Cek konvergensi berdasarkan perubahan centroid
     */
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
    
    /**
     * Handle empty clusters dengan reassignment
     */
    private function handleEmptyClusters($data, &$centroids, &$assignments)
    {
        $k = count($centroids);
        $clusterCounts = array_count_values($assignments);
        
        for ($i = 0; $i < $k; $i++) {
            if (!isset($clusterCounts[$i]) || $clusterCounts[$i] == 0) {
                // Find the cluster with maximum variance
                $maxVariance = -1;
                $maxVarianceCluster = -1;
                
                foreach ($clusterCounts as $cluster => $count) {
                    if ($count > 1) {
                        $variance = $this->calculateClusterVariance($data, $assignments, $cluster);
                        if ($variance > $maxVariance) {
                            $maxVariance = $variance;
                            $maxVarianceCluster = $cluster;
                        }
                    }
                }
                
                if ($maxVarianceCluster !== -1) {
                    // Find the farthest point from centroid in the max variance cluster
                    $farthestIndex = -1;
                    $maxDistance = -1;
                    
                    foreach ($data as $index => $point) {
                        if ($assignments[$index] == $maxVarianceCluster) {
                            $distance = $this->calculateDistance($point, $centroids[$maxVarianceCluster]);
                            if ($distance > $maxDistance) {
                                $maxDistance = $distance;
                                $farthestIndex = $index;
                            }
                        }
                    }
                    
                    // Reassign farthest point to empty cluster
                    if ($farthestIndex !== -1) {
                        $assignments[$farthestIndex] = $i;
                        $centroids[$i] = $data[$farthestIndex];
                        // Recalculate centroid for the donor cluster
                        $this->recalculateCentroid($data, $assignments, $maxVarianceCluster, $centroids);
                    }
                }
            }
        }
    }
    
    /**
     * Hitung variance dalam cluster
     */
    private function calculateClusterVariance($data, $assignments, $cluster)
    {
        $clusterPoints = [];
        foreach ($data as $index => $point) {
            if ($assignments[$index] == $cluster) {
                $clusterPoints[] = $point;
            }
        }
        
        if (count($clusterPoints) <= 1) return 0;
        
        $dimensions = count($clusterPoints[0]);
        $means = array_fill(0, $dimensions, 0);
        
        // Calculate means
        foreach ($clusterPoints as $point) {
            for ($d = 0; $d < $dimensions; $d++) {
                $means[$d] += $point[$d];
            }
        }
        
        for ($d = 0; $d < $dimensions; $d++) {
            $means[$d] /= count($clusterPoints);
        }
        
        // Calculate variance
        $variance = 0;
        foreach ($clusterPoints as $point) {
            for ($d = 0; $d < $dimensions; $d++) {
                $diff = $point[$d] - $means[$d];
                $variance += $diff * $diff;
            }
        }
        
        return $variance / count($clusterPoints);
    }
    
    /**
     * Recalculate centroid untuk cluster tertentu
     */
    private function recalculateCentroid($data, $assignments, $cluster, &$centroids)
    {
        $dimensions = count($data[0]);
        $sum = array_fill(0, $dimensions, 0);
        $count = 0;
        
        foreach ($data as $index => $point) {
            if ($assignments[$index] == $cluster) {
                $count++;
                for ($d = 0; $d < $dimensions; $d++) {
                    $sum[$d] += $point[$d];
                }
            }
        }
        
        if ($count > 0) {
            for ($d = 0; $d < $dimensions; $d++) {
                $centroids[$cluster][$d] = $sum[$d] / $count;
            }
        }
    }
    
    /**
     * Normalisasi data (Min-Max Scaling)
     */
    private function normalizeData($data)
    {
        $n = count($data);
        if ($n == 0) return $data;
        
        $dimensions = count($data[0]);
        $normalized = $data;
        
        // Hitung min dan max untuk setiap dimensi
        $mins = array_fill(0, $dimensions, PHP_FLOAT_MAX);
        $maxs = array_fill(0, $dimensions, PHP_FLOAT_MIN);
        
        foreach ($data as $point) {
            for ($d = 0; $d < $dimensions; $d++) {
                if ($point[$d] < $mins[$d]) $mins[$d] = $point[$d];
                if ($point[$d] > $maxs[$d]) $maxs[$d] = $point[$d];
            }
        }
        
        // Normalisasi ke range [0, 1]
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
    
    /**
     * Standardisasi data (Z-score normalization)
     */
    private function standardizeData($data)
    {
        $n = count($data);
        if ($n == 0) return $data;
        
        $dimensions = count($data[0]);
        $standardized = $data;
        
        // Hitung mean dan std dev untuk setiap dimensi
        $means = array_fill(0, $dimensions, 0);
        $stdDevs = array_fill(0, $dimensions, 0);
        
        // Hitung mean
        foreach ($data as $point) {
            for ($d = 0; $d < $dimensions; $d++) {
                $means[$d] += $point[$d];
            }
        }
        
        for ($d = 0; $d < $dimensions; $d++) {
            $means[$d] /= $n;
        }
        
        // Hitung std dev
        foreach ($data as $point) {
            for ($d = 0; $d < $dimensions; $d++) {
                $diff = $point[$d] - $means[$d];
                $stdDevs[$d] += $diff * $diff;
            }
        }
        
        for ($d = 0; $d < $dimensions; $d++) {
            $stdDevs[$d] = sqrt($stdDevs[$d] / $n);
        }
        
        // Standardisasi
        for ($i = 0; $i < $n; $i++) {
            for ($d = 0; $d < $dimensions; $d++) {
                if ($stdDevs[$d] > 0) {
                    $standardized[$i][$d] = ($data[$i][$d] - $means[$d]) / $stdDevs[$d];
                } else {
                    $standardized[$i][$d] = 0;
                }
            }
        }
        
        return $standardized;
    }
    
    /**
     * Validasi data
     */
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