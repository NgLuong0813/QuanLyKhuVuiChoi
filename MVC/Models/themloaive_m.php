<?php 
    class themloaive_m extends connectDB{
        function themloaive_ins($mlv,$tlv,$gv){
            $sql="INSERT INTO loaive 
            VALUES('$mlv','$tlv','$gv')";
            return mysqli_query($this->con,$sql);
        }
        function checktrungmaloaive($mlv){
            $sql="SELECT * FROM loaive WHERE maloaive='$mlv'";
            $dl=mysqli_query($this->con,$sql);
            $kq=false;
            if(mysqli_num_rows($dl)>0)
                $kq= true;
            return $kq;
        }
    }
?>