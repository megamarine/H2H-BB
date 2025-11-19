<?php

class M_codeigniter extends CI_Model
{

	function query($query)
	{
		return $this->db->query($query);
	}

	function get($table)
	{
		return $this->db->get($table);
	}

	function get_where($table, $where)
	{
		return $this->db->get_where($table, $where);
	}

	function get_where_in($table, $kolom, $data)
	{
		$this->db->select('*');
		$this->db->where_in($kolom, $data);
		return $this->db->get($table);
	}

	function insert($table, $data)
	{
		$this->db->insert($table, $data);
		if ($this->db->affected_rows() > 0) {
			// return $this->db->insert_id();
			return true;
		} else {
			return false;
		}
	}

	function insert_get_id($table, $data)
	{
		$this->db->insert($table, $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
			// return true;
		} else {
			return false;
		}
	}

	function update($table, $data, $where)
	{
		$this->db->update($table, $data, $where);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function update_batch($table, $data, $title)
	{
		$this->db->update_batch($table, $data, $title);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function delete($table, $where)
	{
		$this->db->delete($table, $where);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function delete_in($table, $where, $in)
	{
		$this->db->where_in($where, $in);
		$this->db->delete($table);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function insert_batch($table, $data)
	{
		$this->db->insert_batch($table, $data);
		if ($this->db->affected_rows() > 0) {
			// return $this->db->insert_id();
			return true;
		} else {
			return false;
		}
	}

	function ambil_pphc()
	{
		$query = $this->db->query("
			SELECT * ,DATE_SUB(actual_etd, INTERVAL 3 DAY) AS jatuh_tempo
			FROM tbl_delegate
			WHERE actual_etd >= NOW()
			ORDER BY jatuh_tempo
			limit 1
		");
		return $query->result();
	}

	public function libur_minggu($tglAwal, $tglAkhir)
	{
		// list tanggal merah selain hari minggu
		$libur1 = 0;
		$libur2 = 0;
		// memecah string tanggal awal untuk mendapatkan
		// tanggal, bulan, tahun
		$pecah1 = explode("-", $tglAwal);
		$date1 = $pecah1[2];
		$month1 = $pecah1[1];
		$year1 = $pecah1[0];

		// memecah string tanggal akhir untuk mendapatkan
		// tanggal, bulan, tahun
		$pecah2 = explode("-", $tglAkhir);
		$date2 = $pecah2[2];
		$month2 = $pecah2[1];
		$year2 =  $pecah2[0];

		// mencari selisih hari dari tanggal awal dan akhir
		$jd1 = GregorianToJD($month1, $date1, $year1);
		$jd2 = GregorianToJD($month2, $date2, $year2);

		$selisih = $jd2 - $jd1;


		// proses menghitung tanggal merah dan hari minggu
		// di antara tanggal awal dan akhir
		for ($i = 0; $i <= $selisih; $i++) {
			// menentukan tanggal pada hari ke-i dari tanggal awal
			$tanggal = mktime(0, 0, 0, $month1, $date1 + $i, $year1);
			$tglstr = date("Y-m-d", $tanggal);

			// menghitung jumlah tanggal pada hari ke-i
			// yang masuk dalam daftar tanggal merah selain minggu
			$query = $this->db->query("SELECT tanggal_libur FROM tbl_libur WHERE tanggal_libur = '$tglstr'")->num_rows();
			if ($query != 0) {
				$libur1++;
			}


			// menghitung jumlah tanggal pada hari ke-i
			// yang merupakan hari minggu
			if (date("N", $tanggal) == 7 || date("N", $tanggal) == 6) {
				$libur2++;
			}
		}

		// menghitung selisih hari yang bukan tanggal merah dan hari minggu
		return $libur1 + $libur2;
	}

	public function libur($tglAwal, $tglAkhir)
	{
		// list tanggal merah selain hari minggu
		$libur1 = 0;
		$libur2 = 0;
		// memecah string tanggal awal untuk mendapatkan
		// tanggal, bulan, tahun
		$pecah1 = explode("-", $tglAwal);
		$date1 = $pecah1[2];
		$month1 = $pecah1[1];
		$year1 = $pecah1[0];

		// memecah string tanggal akhir untuk mendapatkan
		// tanggal, bulan, tahun
		$pecah2 = explode("-", $tglAkhir);
		$date2 = $pecah2[2];
		$month2 = $pecah2[1];
		$year2 =  $pecah2[0];

		// mencari selisih hari dari tanggal awal dan akhir
		$jd1 = GregorianToJD($month1, $date1, $year1);
		$jd2 = GregorianToJD($month2, $date2, $year2);

		$selisih = $jd2 - $jd1;


		// proses menghitung tanggal merah dan hari minggu
		// di antara tanggal awal dan akhir
		for ($i = 0; $i <= $selisih; $i++) {
			// menentukan tanggal pada hari ke-i dari tanggal awal
			$tanggal = mktime(0, 0, 0, $month1, $date1 + $i, $year1);
			$tglstr = date("Y-m-d", $tanggal);

			// menghitung jumlah tanggal pada hari ke-i
			// yang masuk dalam daftar tanggal merah selain minggu
			$query = $this->db->query("SELECT tanggal_libur FROM tbl_libur WHERE tanggal_libur = '$tglstr'")->num_rows();
			if ($query != 0) {
				$libur1++;
			}


			// menghitung jumlah tanggal pada hari ke-i
			// yang merupakan hari minggu
			// if (date("N", $tanggal) == 7)
			// {
			//    $libur2++;
			// }
		}

		// menghitung selisih hari yang bukan tanggal merah dan hari minggu
		return $libur1;
	}

	public function lama_kerja_jam($id, $start, $end)
	{
		//jika pengerjaan tidak lebih satu hari
		if (date('Y-m-d', strtotime($start)) == date('Y-m-d', strtotime($end))) {
			$time1 = strtotime($start);
			$time2 = strtotime($end);

			$diff  = $time2 - $time1;

			$jam = floor($diff / (60 * 60));
			$menit = floor(($diff - (($jam) * (60 * 60))) / 60);

			$data = array(
				'jam' => $jam,
				'menit' => $menit
			);

			return ($data);
		} else {
			//lebih satu hari
			$date_start = new DateTime($start);
			$date_end = new DateTime($end);
			$balance = date_diff($date_start, $date_end);

			$libur = $this->M_codeigniter->libur(date('Y-m-d', strtotime($start)), date('Y-m-d', strtotime($end)));

			$balanceDay = (($balance->format('%a')) - $libur); //hitung selisih hari

			$y = 0;

			for ($i = 0; $i <= $balanceDay; $i++) {
				$z = date('D', strtotime("+$i days", strtotime($start))); //ambil detik dari tanggal
				$query = $this->db->query("
					SELECT jumlah_kerja FROM tbl_jam_kerja where fk_user_kerja = '$id' AND hari_kerja = '$z'
				")->result();

				$y += $query[0]->jumlah_kerja;
			}


			$c = date('D', strtotime($start)); //hari awal kerja

			$awal = $this->db->query("
				SELECT jam_kerja_akhir, jumlah_kerja FROM tbl_jam_kerja where fk_user_kerja = '$id' AND hari_kerja = '$c'
				")->result();

			$a = $awal[0]->jumlah_kerja; //jumlah lama kerja hari pertama

			$d = date('D', strtotime($end)); //hari akhih

			$akhir = $this->db->query("
				SELECT jam_kerja_awal, jumlah_kerja FROM tbl_jam_kerja where fk_user_kerja = '$id' AND hari_kerja = '$d'
				")->result();

			$b = $akhir[0]->jumlah_kerja; //jumlah lama kerja hari akhir

			if ($balanceDay == 0) {
				$waktu_tanpa_awal_akhir = 0;
			} else {
				$waktu_tanpa_awal_akhir = $y - ($a + $b); //detik full di kurangi detik hari pertama dan terakhir berdasarkan jumlah array work	
			}

			//hitung hari pertama, dari start sampai pukul 20:00
			$jam_awal = $awal[0]->jam_kerja_akhir;
			$hari_pertama = date("Y-m-d $jam_awal", strtotime($start));


			$hari_awal_1 = strtotime($start);
			$hari_awal_2 = strtotime($hari_pertama);
			$hari_ke1 = $hari_awal_2 - $hari_awal_1;

			//hitung hari terakhir, dari awal kerja sampai waktu selesai
			$jam_akhir = $akhir[0]->jam_kerja_awal;
			$hari_end = date("Y-m-d $jam_akhir", strtotime($end));
			$hari_end_1 = strtotime($end);
			$hari_end_2 = strtotime($hari_end);
			$hari_ke2 = $hari_end_1 - $hari_end_2;

			//total detik kerja
			$total = $waktu_tanpa_awal_akhir + $hari_ke1 + $hari_ke2;

			//konfersi jam,menit,detik
			$jam = floor($total / (60 * 60));
			$menit = floor(($total - (($jam) * (60 * 60))) / 60);

			$data = array(
				'jam' => $jam,
				'menit' => $menit
			);

			return ($data);
		}
	}

	function lama_kerja_hari($start, $end)
	{
		// $start = '2018-10-25 09:23:27';
		// $end = '2018-10-31 20:00:00';

		$time1 = strtotime($start);
		$time2 = strtotime($end);

		if (date("Y-m-d", strtotime($start)) == date("Y-m-d", strtotime($end))) {

			$diff = $time2 - $time1;
			$balanceDay = 0;
		} else {

			$libur = $this->M_codeigniter->libur_minggu(date('Y-m-d', strtotime($start)), date('Y-m-d', strtotime($end))) * 86400;

			$date_start = new DateTime(date("Y-m-d", strtotime($start)));
			$date_end = new DateTime(date("Y-m-d", strtotime($end)));
			$balance = date_diff($date_start, $date_end);
			$id = user()->id_user;

			$balanceDay = $balance->d; //hitung selisih hari

			$bukan_jam_kerja = 0;

			if ($balanceDay > 1) { // jika pengerjaan lebih dari 1 hari

				for ($i = 0; $i <= $balanceDay; $i++) {

					$z = date('D', strtotime("+$i days", strtotime($start)));
					$tgl = date('Y-m-d H:i:s', strtotime("+$i days", strtotime($start)));
					$query = $this->db->query("
						SELECT * FROM tbl_jam_kerja where fk_user_kerja = '$id' AND hari_kerja = '$z'
					")->row();

					if ($query->jumlah_kerja != 0) {
						if ($i == 0 || $i == $balanceDay) {
							if ($i == 0) { //time proses hari pertama
								$start1 = date("Y-m-d H:i:s", strtotime($start));
								$end1 = date("Y-m-d 23:59:00", strtotime($start));
								$jam_kerja_akhir = date("Y-m-d $query->jam_kerja_akhir", strtotime($start));
								$lama_kerja = strtotime($jam_kerja_akhir) - strtotime($start1); //jam kerja
								$jam_perhari = strtotime($end1) - strtotime($start1); //total jam kerja sehari full
								$minus = $jam_perhari - $lama_kerja; //bukan jam kerja
								$bukan_jam_kerja += $minus;
							} else { //time proses hari terakhir
								$start1 = date("Y-m-d 00:00:00", strtotime($tgl));
								$end1 = date("Y-m-d H:i:s", strtotime($end));
								$jam_kerja_awal = date("Y-m-d $query->jam_kerja_awal", strtotime($tgl));
								$total_jam_kerja = strtotime($end1) - strtotime($jam_kerja_awal); //jam kerja
								$total_jam_sehari = strtotime($end1) - strtotime($start1); //total jam kerja sehari full
								$minus = $total_jam_sehari - $total_jam_kerja; //bukan jam kerja
								$bukan_jam_kerja += $minus;
							}
						} else { //time proses selain hari pertama dan terakhir
							$start1 = date("Y-m-d 00:00:00", strtotime($start));
							$end1 = date("Y-m-d 23:59:00", strtotime($start));
							$start_kerja = date("Y-m-d $query->jam_kerja_awal", strtotime($tgl));
							$selesai_kerja = date("Y-m-d $query->jam_kerja_akhir", strtotime($tgl));
							$lama_kerja = strtotime($selesai_kerja) - strtotime($start_kerja); //jam kerja
							$jam_perhari = strtotime($end1) - strtotime($start1); //total jam kerja sehari full
							$minus = $jam_perhari - $lama_kerja; //bukan jam kerja
							$bukan_jam_kerja += $minus;
						}
					}
				}
			} else {
				$z = date('D', strtotime($start));
				$query = $this->db->query("
					SELECT * FROM tbl_jam_kerja where fk_user_kerja = '$id' AND hari_kerja = '$z'
					")->row();

				$end1 				= date("Y-m-d $query->jam_kerja_akhir", strtotime($start));
				$jam_kerja_awal 	= date("Y-m-d $query->jam_kerja_awal", strtotime($end));

				$minus = strtotime($jam_kerja_awal) - strtotime($end1);
				$bukan_jam_kerja += $minus;
			}
			$pengerjaan = $time2 - $time1;
			$diff = $pengerjaan - ($libur + $bukan_jam_kerja);
		}

		$jam = floor($diff / (60 * 60));
		$menit = floor(($diff - (($jam) * (60 * 60))) / 60);

		$data = array(
			'start'	=> $start,
			'end'	=> $end,
			'hari' 	=> $balanceDay,
			'jam' => $jam,
			'minutes' => $menit,
		);

		return ($data);
	}

	function lama_pengerjaan_bersih($data_assignment)
	{

		$istirahat = 0;

		$time_revisi = 0;

		if (date("Y-m-d", strtotime($data_assignment->start_date_assignment)) == date("Y-m-d", strtotime($data_assignment->end_date_assignment))) { //jika selesai di hari yang sama (< 1 hari)

			$hari = date('D', strtotime($data_assignment->start_date_assignment));

			$query = $this->db->query("
						SELECT * FROM tbl_jam_kerja where fk_user_kerja = '$data_assignment->fk_user_assignment' AND hari_kerja = '$hari'
					")->row();

			if (date('H:i:s', strtotime($data_assignment->start_date_assignment)) < $query->jam_istirahat_awal) {
				$awal_istirahat = strtotime(date("Y-m-d $query->jam_istirahat_awal", strtotime($data_assignment->start_date_assignment)));
				$akhir_istirahat =  strtotime(date("Y-m-d $query->jam_istirahat_akhir", strtotime($data_assignment->start_date_assignment)));

				if (date('H:i:s', strtotime($data_assignment->end_date_assignment)) > $query->jam_istirahat_akhir) {
					$istirahat += $akhir_istirahat - $awal_istirahat;
				} elseif (date('H:i:s', strtotime($data_assignment->end_date_assignment)) > $query->jam_istirahat_awal && date('H:i:s', strtotime($data_assignment->end_date_assignment)) < $query->jam_istirahat_akhir) {
					$istirahat += strtotime($data_assignment->end_date_assignment) - $awal_istirahat;
				}
			}

			$pengerjaan = strtotime($data_assignment->end_date_assignment) - strtotime($data_assignment->start_date_assignment);


			$time_revisi += strtotime($data_assignment->end_date_revisi1) - strtotime($data_assignment->start_date_revisi1);
			$time_revisi += strtotime($data_assignment->end_date_revisi2) - strtotime($data_assignment->start_date_revisi2);
			$time_revisi += strtotime($data_assignment->end_date_revisi3) - strtotime($data_assignment->start_date_revisi3);
			$time_revisi += strtotime($data_assignment->end_date_revisi4) - strtotime($data_assignment->start_date_revisi4);

			$kerja_bersih = $pengerjaan + $time_revisi - $istirahat;

			$jam = floor($kerja_bersih / (60 * 60));
			$menit = floor(($kerja_bersih - (($jam) * (60 * 60))) / 60);

			$data = array(
				'jam' => $jam,
				'minutes' => $menit
			);
		} else {
			$date_start = new DateTime(date("Y-m-d", strtotime($data_assignment->start_date_assignment)));
			$date_end = new DateTime(date("Y-m-d", strtotime($data_assignment->end_date_assignment)));
			$balance = date_diff($date_start, $date_end);
			$id = $data_assignment->fk_user_assignment;

			$libur = $this->M_codeigniter->libur_minggu(date('Y-m-d', strtotime($data_assignment->start_date_assignment)), date('Y-m-d', strtotime($data_assignment->end_date_assignment))) * 86400;

			$balanceDay = $balance->d; //hitung selisih hari

			$bukan_jam_kerja = 0;
			$count = 0;
			$libur_revisi = 0;

			if ($balanceDay > 1) { //jika proses dokumen melebihi 1 hari

				for ($i = 0; $i <= $balanceDay; $i++) {
					$count += 1;
					$z = date('D', strtotime("+$i days", strtotime($data_assignment->start_date_assignment)));
					$tgl = date('Y-m-d H:i:s', strtotime("+$i days", strtotime($data_assignment->start_date_assignment)));
					$query = $this->db->query("
						SELECT * FROM tbl_jam_kerja where fk_user_kerja = '$id' AND hari_kerja = '$z'
					")->row();

					if ($query->jumlah_kerja != 0) {
						if ($i == 0 || $i == $balanceDay) {
							if ($i == 0) { //lama kerja di hari pertama
								$start1 = date("Y-m-d H:i:s", strtotime($data_assignment->start_date_assignment));
								$end1 = date("Y-m-d 23:59:00", strtotime($data_assignment->start_date_assignment));
								$selesai_kerja = date("Y-m-d $query->jam_kerja_akhir", strtotime($data_assignment->start_date_assignment));
								$lama_kerja = strtotime($selesai_kerja) - strtotime($start1); //lama kerja di hari pertama
								$jam_perhari = strtotime($end1) - strtotime($start1);
								$minus = $jam_perhari - $lama_kerja;
								$bukan_jam_kerja += $minus;
								if (date('H:i:s', strtotime($data_assignment->start_date_assignment)) < $query->jam_istirahat_awal) {
									$start_istirahat = date("Y-m-d $query->jam_istirahat_awal", strtotime($data_assignment->start_date_assignment));
									$end_istirahat	 = date("Y-m-d $query->jam_istirahat_akhir", strtotime($data_assignment->start_date_assignment));
									$istirahat += strtotime($end_istirahat) - strtotime($start_istirahat);
								}
							} else { //lama kerja di hari terakhir
								$start1 = date("Y-m-d 00:00:00", strtotime($tgl));
								$end1 = date("Y-m-d H:i:s", strtotime($data_assignment->end_date_assignment));
								$start_kerja = date("Y-m-d $query->jam_kerja_awal", strtotime($tgl));
								$lama_kerja = strtotime($end1) - strtotime($start_kerja); //lama kerja di hari terakhir
								$jam_perhari = strtotime($end1) - strtotime($start1);
								$minus = $jam_perhari - $lama_kerja;
								$bukan_jam_kerja += $minus;

								if (date('H:i:s', strtotime($data_assignment->end_date_assignment)) > $query->jam_istirahat_awal) {
									$start_istirahat = date("Y-m-d $query->jam_istirahat_awal", strtotime($data_assignment->end_date_assignment));
									$end_istirahat	 = date("Y-m-d $query->jam_istirahat_akhir", strtotime($data_assignment->end_date_assignment));
									$istirahat += strtotime($end_istirahat) - strtotime($start_istirahat);
								}
							}
						} else { //lama kerja selain hari pertama dan akhir
							$start1 = date("Y-m-d 00:00:00", strtotime($tgl));
							$end1 = date("Y-m-d 23:59:00", strtotime($tgl));
							$jam_kerja_awal = date("Y-m-d $query->jam_kerja_awal", strtotime($tgl));
							$jam_kerja_akhir = date("Y-m-d $query->jam_kerja_akhir", strtotime($tgl));

							$total_jam_kerja = strtotime($jam_kerja_akhir) - strtotime($jam_kerja_awal);
							$total_jam_sehari = strtotime($end1) - strtotime($start1);

							$minus = $total_jam_sehari - $total_jam_kerja;
							$bukan_jam_kerja += $minus;

							$start_istirahat = date("Y-m-d $query->jam_istirahat_awal", strtotime($tgl));
							$end_istirahat	 = date("Y-m-d $query->jam_istirahat_akhir", strtotime($tgl));
							$istirahat += strtotime($end_istirahat) - strtotime($start_istirahat);
						}
					}
				}
			} else { //jika 1 hari

				$z = date('D', strtotime($data_assignment->start_date_assignment));
				$tgl = date('Y-m-d H:i:s', strtotime($data_assignment->start_date_assignment));
				$query = $this->db->query("
					SELECT * FROM tbl_jam_kerja where fk_user_kerja = '$id' AND hari_kerja = '$z'
				")->row();

				$end1 				= date("Y-m-d $query->jam_kerja_akhir", strtotime($data_assignment->start_date_assignment));
				$jam_kerja_awal 	= date("Y-m-d $query->jam_kerja_awal", strtotime($data_assignment->end_date_assignment));

				$minus = strtotime($jam_kerja_awal) - strtotime($end1);
				$bukan_jam_kerja += $minus;


				if (date('H:i:s', strtotime($data_assignment->start_date_assignment)) < $query->jam_istirahat_awal) {
					$start_istirahat = date("Y-m-d $query->jam_istirahat_awal", strtotime($data_assignment->start_date_assignment));
					$end_istirahat	 = date("Y-m-d $query->jam_istirahat_akhir", strtotime($data_assignment->start_date_assignment));
					$istirahat += strtotime($end_istirahat) - strtotime($start_istirahat);
				}
				if (date('H:i:s', strtotime($data_assignment->end_date_assignment)) > $query->jam_istirahat_akhir) {
					$start_istirahat = date("Y-m-d $query->jam_istirahat_awal", strtotime($data_assignment->end_date_assignment));
					$end_istirahat	 = date("Y-m-d $query->jam_istirahat_akhir", strtotime($data_assignment->end_date_assignment));
					$istirahat += strtotime($end_istirahat) - strtotime($start_istirahat);
				}
			}

			// cari libur ketika mengerjakan revisi

			if ($data_assignment->start_date_revisi1 != null) {
				$libur_revisi += $this->M_codeigniter->libur_minggu(date('Y-m-d', strtotime($data_assignment->start_date_revisi1)), date('Y-m-d', strtotime($data_assignment->end_date_revisi1)));
			}

			if ($data_assignment->start_date_revisi2 != null) {
				$libur_revisi += $this->M_codeigniter->libur_minggu(date('Y-m-d', strtotime($data_assignment->start_date_revisi12)), date('Y-m-d', strtotime($data_assignment->end_date_revisi2)));
			}

			if ($data_assignment->start_date_revisi3 != null) {
				$libur_revisi += $this->M_codeigniter->libur_minggu(date('Y-m-d', strtotime($data_assignment->start_date_revisi3)), date('Y-m-d', strtotime($data_assignment->end_date_revisi3)));
			}

			if ($data_assignment->start_date_revisi4 != null) {
				$libur_revisi += $this->M_codeigniter->libur_minggu(date('Y-m-d', strtotime($data_assignment->start_date_revisi4)), date('Y-m-d', strtotime($data_assignment->end_date_revisi4)));
			}

			//cari lama pengerjaan
			$pengerjaan = strtotime($data_assignment->end_date_assignment) - strtotime($data_assignment->start_date_assignment);

			//cari lama pengerjaan revisi
			if ($data_assignment->start_date_revisi1 != null) {
				$time_revisi += strtotime($data_assignment->end_date_revisi1) - strtotime($data_assignment->start_date_revisi1);
			}

			if ($data_assignment->start_date_revisi2 != null) {
				$time_revisi += strtotime($data_assignment->end_date_revisi2) - strtotime($data_assignment->start_date_revisi2);
			}

			if ($data_assignment->start_date_revisi3 != null) {
				$time_revisi += strtotime($data_assignment->end_date_revisi3) - strtotime($data_assignment->start_date_revisi3);
			}

			if ($data_assignment->start_date_revisi4 != null) {
				$time_revisi += strtotime($data_assignment->end_date_revisi4) - strtotime($data_assignment->start_date_revisi4);
			}

			// total waktu revisi dan pause

			// hitung waktu revisi bersih 
			$real_revisi = $time_revisi - $libur_revisi;

			$kerja_bersih = ($pengerjaan + $real_revisi) - $libur - $bukan_jam_kerja - $istirahat;

			$jam = floor($kerja_bersih / (60 * 60));
			$menit = floor(($kerja_bersih - (($jam) * (60 * 60))) / 60);

			$data = array(
				'hari'	=> $balanceDay,
				'jam' => $jam,
				'minutes' => $menit
			);
		}

		return ($data);
	}
}
