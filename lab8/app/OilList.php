<?php
require_once('BaseList.php');
require_once('Oil.php');
require_once('DBConnect.php');

class OilList extends BaseList {
    
    public function add($params){
        $elem = new Oil(
            $params['id'],
            $params['commonName'],
            $params['oilTypeid'],     
            $params['oilTypename'],   
            $params['purposeid'],     
            $params['purposename']    
        );
        array_push($this->list, $elem);
    }

    public function update($params){
        for ($i=0; $i<count($this->list); $i++){
            if($this->list[$i]->getId() == $params['id']){
                $this->list[$i]->update($params['commonName'], $params['oilTypeid'], $params['purposeid']);
                break;
            }
        }
    }

    public function getAsJSON(){
        $content = '{ "oils": [';
        for ($i=0; $i<count($this->list); $i++){
            $content .= $this->list[$i]->getAsJSON() . ",";
        }
        $content = substr($content, 0, -1);
        $content .= ' ] }';
        return $content;
    }

    public function getAsXML(){
        $content = '<oils>';
        for ($i=0; $i<count($this->list); $i++){
            $content .= $this->list[$i]->getAsXML();
        }
        $content .= '</oils>';
        return $content;
    }

    public function readFromCSV($filePath){
        $fp = fopen($filePath, 'r');
        if ($fp === false) {
            die('Error: Cannot open the CSV file.');
        }
        while (($row = fgetcsv($fp, 10000, ",", "`", "\\")) !== false) {
            $this->add([
                'id' => 0, 
                'commonName' => $row[0], 
                'oilTypeid' => $row[1], 
                'purposeid' => $row[2],
                'oilTypename' => 'CSV Import', 
                'purposename' => 'CSV Import'
            ]);
        }
        fclose($fp);
    }
    public function getAllFromDatabase(){
        global $conn;
        $sql = "SELECT oil.*, types.name AS typename, purpose.name AS purposename 
                FROM oil
                INNER JOIN types ON types.id = oil.oilTypeid
                INNER JOIN purpose ON purpose.id = oil.purposeid";
        
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $this->add($row);
            }
        }
    }

    public function getAllFromDatabaseById($id){
        global $conn;
        $stmt = $conn->prepare("SELECT oil.*, types.name AS typename, purpose.name AS purposename 
        FROM oil
        INNER JOIN types ON types.id = oil.oilTypeid
        INNER JOIN purpose ON purpose.id = oil.purposeid
        WHERE oil.id=?");
        
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        } else {
            return null;
        }
    }

    public function addOilProperty($oilid, $propertyid, $value){
        global $conn;
        $stmt = $conn->prepare("INSERT INTO oil_properties (oil_id, property_id, value) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $oilid, $propertyid, $value);
        $stmt->execute();
        return $conn->insert_id;
    }

    public function updateOilProperty($oilid, $propertyid, $value){
        global $conn;
        
        // 1. Перевіряємо (oil_id та property_id з підкресленням)
        $stmt = $conn->prepare("SELECT * from `oil_properties` WHERE oil_id=? and property_id=?;");
        $stmt->bind_param("ss", $oilid, $propertyid);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // 2. Оновлюємо (oil_id та property_id з підкресленням)
            $stmt = $conn->prepare("UPDATE `oil_properties` SET `value`=? WHERE `oil_id`=? and `property_id`=?;");
            $stmt->bind_param("sss", $value, $oilid, $propertyid);
            $stmt->execute();
        } else {
            // 3. Вставляємо (тут краще явно вказати колонки: oil_id, property_id, value)
            $stmt = $conn->prepare("INSERT INTO oil_properties (oil_id, property_id, value) VALUES (?,?,?)");
            $stmt->bind_param("sss", $oilid, $propertyid, $value);
            $stmt->execute();
        }
    }

    public function insertIntoDatabase($params){
        global $conn;
        $stmt = $conn->prepare("INSERT INTO oil VALUES (DEFAULT, ?, ?, (SELECT name FROM types WHERE id=?), ?, (SELECT name FROM purpose WHERE id=?))");
        $stmt->bind_param("sssss", 
            $params['commonName'], 
            $params['oilTypeid'], 
            $params['oilTypeid'], 
            $params['purposeid'], 
            $params['purposeid'] 
        );
        
        $stmt->execute();
        return $conn->insert_id;
    }

    public function updateDatabaseById($params){
        global $conn;
        $stmt = $conn->prepare("UPDATE oil SET commonName=?, oilTypeid=?, oilTypename=(SELECT name FROM types WHERE id=?), purposeid=?, purposename=(SELECT name FROM purpose WHERE id=?) WHERE id=?");
        $stmt->bind_param("ssssss", $params['commonName'], $params['oilTypeid'], $params['oilTypeid'], $params['purposeid'], $params['purposeid'], $params['id']);
        $stmt->execute();
    }

    public function deleteFromDatabaseById($id){
        global $conn;
        $stmt = $conn->prepare("DELETE FROM oil WHERE id=?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
    }

    public function getOilPropertiesById($id){
        global $conn;
        $stmt = $conn->prepare("SELECT oil_properties.*, properties.name, properties.units 
                                FROM oil_properties
                                INNER JOIN properties ON properties.id = oil_properties.property_id 
                                WHERE oil_properties.oil_id = ?");
                                
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $props = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $props[] = $row;
            }
        }
        return $props;
    }
    public function getAllFromDatabaseBySearchCriteria($search){
        global $conn;
        $stmt = $conn->prepare("SELECT oils.*, types.name AS typename, purpose.name AS purposename
        FROM oils
        INNER JOIN types ON types.id = oils.type_id
        INNER JOIN purpose ON purpose.id = oils.purpose_id
        WHERE oils.name LIKE ? OR oils.formula LIKE ? OR types.name LIKE ? OR purpose.name LIKE ?");
        $stmt->bind_param("ssss", $search,$search,$search,$search);
        $search="%".$search."%";
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $this->add($row);
        }
        }
    }
}