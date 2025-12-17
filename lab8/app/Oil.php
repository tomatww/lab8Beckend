<?php
require_once('BaseEntity.php');
require_once('DBConnect.php');

class Oil extends BaseEntity{
    private $commonName;
    private $oilTypeid;
    private $oilTypename;
    private $purposeid;
    private $purposename;

    public function __construct($id, $commonName, $oilTypeid, $oilTypename, $purposeid, $purposename){
        $this->id = $id;
        $this->commonName = $commonName;
        $this->oilTypeid = $oilTypeid;
        $this->oilTypename = $oilTypename;
        $this->purposeid = $purposeid;
        $this->purposename = $purposename;
    }

    public function display(){
        echo $this->id.". ".$this->commonName."</br>";
        echo "Тип: <i>".$this->oilTypename."</i></br>"; // Виправлено на oilTypename
        echo "Призначення: <b>".$this->purposename."</b></br>"; // Виправлено на purposename
    }

    public function update($commonName, $oilTypeid, $purposeid){
        $this->commonName = $commonName;
        $this->oilTypeid = $oilTypeid;
        $this->purposeid = $purposeid;
    }

    public function __destruct(){
        $this->id = null;
        $this->commonName = null;
        $this->oilTypeid = null;
        $this->purposeid = null;
    }

    public function getAsJSON(){
        return '{
            "id": "'.$this->id.'",
            "commonName": "'.$this->commonName.'",
            "oilTypeid": "'.$this->oilTypeid.'",
            "oilTypename": "'.$this->oilTypename.'",
            "purposeid": "'.$this->purposeid.'",
            "purposename": "'.$this->purposename.'",
            "properties":'.json_encode($this->getOilProperties()).'
        }';
    }

    public function getAsXML(){
        return '<oil>
                    <id>'.$this->id.'</id>
                    <commonName>'.$this->commonName.'</commonName>
                    <oilType>'.$this->oilTypename.'</oilType>
                    <purpose>'.$this->purposename.'</purpose>
                </oil>';
    }

    public function getAsAssociativeArray(){
        return [
                'id'=>$this->id,
                'commonName'=>$this->commonName,
                'oilType'=>$this->oilTypename,
                'purpose'=>$this->purposename,
                ];
    }

    public function getOilProperties(){
        global $conn;
        $stmt = $conn->prepare("SELECT oil_properties.*, properties.name, properties.units 
                                FROM oil_properties
                                INNER JOIN properties ON properties.id = oil_properties.property_id 
                                WHERE oil_properties.oil_id = ?");
        $stmt->bind_param("s", $this->id);
        $stmt->execute();
        $result = $stmt->get_result();
        $array=[];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                array_push($array, $row);
            }
        } 
        return $array;
    }

    public function getAsTableRow(){
        $propArray = $this->getOilProperties();
        $propertiesContent = '';
        
        for($i=0; $i<count($propArray); $i++){
            // --- ДОДАНО ПЕРЕВІРКУ ---
            // Якщо value не пусте, то додаємо рядок. Якщо пусте - пропускаємо.
            if (!empty($propArray[$i]['value'])) {
                $propertiesContent .= $propArray[$i]['name'].': '.$propArray[$i]['value'].' '.$propArray[$i]['units'].'</br>';
            }
        }
        
        return '<tr>
                    <td>'.$this->id.'</td>
                    <td>'.$this->commonName.'</td>
                    <td>'.$this->oilTypename.'</td> 
                    <td>'.$this->purposename.'</td>
                    <td>'.$propertiesContent.'</td>
                    <td>
                        <a class="btn btn-warning" href="./oils.php?action=update&id='.$this->id.'">Редагувати</a>
                        <a class="btn btn-danger" href="./oils.php?action=delete&id='.$this->id.'">Видалити</a>
                    </td>
                </tr>';
    }

    public function getAsIndexedArray(){
        return [$this->commonName, $this->oilTypename, $this->purposename];
    }
}
?>