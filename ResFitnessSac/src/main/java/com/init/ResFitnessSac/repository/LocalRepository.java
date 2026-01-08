package com.init.ResFitnessSac.repository;

import java.util.List;

import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;

import com.init.ResFitnessSac.entity.Local;

import jakarta.transaction.Transactional;

@Repository
public interface LocalRepository extends JpaRepository<Local,Integer> {
	List<Local>findAll();
	Local findById(int id);
	@Transactional
	void deleteById(int idLocal);

}
