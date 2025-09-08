<?php 
class themloaive_c extends controller{
    private $themloaive_c;
    function __construct()
    {
        $this->themloaive_m=$this->model('themloaive_m');
    }
    function Get_data(){
        $this->view('Masterlayout',[
            'page'=>'themloaive_v'
        ]);
    }
    function themmoi(){
        if(isset($_POST['btnLuu'])){
            $mlv=$_POST['txtmaloaive'];
            $tlv=$_POST['txttenloaive'];
            $gv=$_POST['txtgiave'];
            //Kiểm tra trùng mã loại vé
            $kq1=$this->themloaive_m->checktrungmaloaive($mlv);
            if($kq1){
                echo '<script>alert("Trùng mã loại vé!")</script>';    
            }
            else{
                //gọi hàm chèn dl tacgia_ins trong tacgia của model
                $kq=$this->themloaive_m->themloaive_ins($mlv,$tlv,$gv);
                if($kq){
                    echo '<script>alert("Thêm mới thành công!")</script>';    
                }
                else{
                    echo '<script>alert("Thêm mới thất bại!")</script>';    
                }
            }
            //Gọi lại giao diện
            $this->view('Masterlayout',[
                'page'=>'themloaive_v',
                'maloaive'=>$mlv,
                'tenloaive'=>$tlv,
                'giave'=>$gv
            ]);
        }
    }
}
?>
