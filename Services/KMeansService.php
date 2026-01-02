<!--  services/KMeansService.php -->
<?php
class KMeansService {
    private $k;
    private $data;
    private $centroids;
    private $clusters;

    public function __construct($k, $data) {
        $this->k = $k;
        $this->data = $data;
        $this->initCentroids();
    }

    private function initCentroids() {
        $keys = array_keys($this->data);
        shuffle($keys);
        for ($i = 0; $i < $this->k; $i++) {
            $this->centroids[$i] = $this->data[$keys[$i]];
        }
    }

    private function assignClusters() {
        $this->clusters = array_fill(0, $this->k, []);
        foreach ($this->data as $id => $point) {
            $minDist = INF;
            $closest = 0;
            foreach ($this->centroids as $cluster => $centroid) {
                $dist = $this->euclideanDistance($point, $centroid);
                if ($dist < $minDist) {
                    $minDist = $dist;
                    $closest = $cluster;
                }
            }
            $this->clusters[$closest][] = $id;
        }
    }

    private function updateCentroids() {
        $changed = false;
        foreach ($this->clusters as $cluster => $ids) {
            if (empty($ids)) continue;
            $newCentroid = array_fill(0, count($this->data[array_key_first($this->data)]), 0);
            foreach ($ids as $id) {
                foreach ($this->data[$id] as $dim => $val) {
                    $newCentroid[$dim] += $val;
                }
            }
            foreach ($newCentroid as &$val) {
                $val /= count($ids);
            }
            if ($newCentroid != $this->centroids[$cluster]) {
                $changed = true;
            }
            $this->centroids[$cluster] = $newCentroid;
        }
        return $changed;
    }

    public function run($maxIter = 100) {
        $iter = 0;
        do {
            $this->assignClusters();
            $changed = $this->updateCentroids();
        } while ($changed && $iter++ < $maxIter);

        $results = [];
        foreach ($this->clusters as $cluster => $ids) {
            foreach ($ids as $id) {
                $results[$id] = $cluster;
            }
        }
        return $results;
    }

    public function getCentroids() {
        return $this->centroids;
    }

    private function euclideanDistance($a, $b) {
        $sum = 0;
        foreach ($a as $i => $val) {
            $sum += pow($val - $b[$i], 2);
        }
        return sqrt($sum);
    }
}
?>